<?php
namespace App\Services\Tygo;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KeyfacilImporter
{
    public function __construct(private KeyfacilReader $reader) {}

    public function prepare(string $kind, string $file, string $filename, string $scope, string $cut): array
    {
        $zone=new DateTimeZone('America/Lima');
        $scope=$kind==='stock'?'actual':$scope;
        $stamp=DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$cut,$zone);
        if (!in_array($kind,['ventas','compras','stock'],true)
            || ($kind!=='stock' && !preg_match('/^20[0-9]{2}-(0[1-9]|1[0-2])$/D',$scope))
            || !$stamp || $stamp->format('Y-m-d H:i:s')!==$cut
            || $stamp>new DateTimeImmutable('+5 minutes',$zone)
            || ($kind!=='stock' && $scope>substr($cut,0,7))) {
            throw new RuntimeException('Tipo, mes o corte inválidos. Indica la hora real de exportación en Lima.');
        }
        if (!is_file($file) || !is_readable($file) || filesize($file)>10*1024*1024 ||
            strtolower(pathinfo($filename,PATHINFO_EXTENSION))!=='xlsx') {
            throw new RuntimeException('Se exige archivo XLSX local de hasta 10 MB.');
        }
        $sha=hash_file('sha256',$file);
        $data=$this->reader->read($kind,$file,$scope,substr($cut,0,10));
        if ($sha===false || hash_file('sha256',$file)!==$sha) throw new RuntimeException('El archivo cambió durante la lectura.');
        return ['kind'=>$kind,'scope'=>$scope,'cut'=>$cut,'filename'=>mb_substr(basename(str_replace('\\','/',$filename)),0,255),'sha'=>$sha,'data'=>$data];
    }

    private function assess(array $p, $previous): array
    {
        $data=$p['data'];
        $issues=[]; $missing=0; $duplicate=false;
        if (($data['summary']['clasificaciones']['revisar']??0)>0) $issues[]='Tipos desconocidos: se requiere revisión.';
        if ($p['kind']!=='stock' && $data['summary']['diferencias_total']>0) $issues[]='Hay diferencias en los totales documentales.';
        if ($previous) {
            $duplicate=$previous->sha256===$p['sha'];
            if (!$duplicate && strcmp($p['cut'],$previous->source_cutoff)<=0) $issues[]='Corte no posterior al vigente.';
            if (!$duplicate) {
                if ($p['kind']==='stock') {
                    $signature=fn($code,$name)=>hash('sha256',json_encode([mb_strtoupper(trim($code)),mb_strtoupper(trim($name))],JSON_THROW_ON_ERROR));
                    $new=[];
                    foreach ($data['stock'] as $s) {
                        $k=$signature($s['product_code'],$s['product_name']); $new[$k]=($new[$k]??0)+1;
                    }
                    foreach (DB::table('tygo_import_stock')->where('batch_id',$previous->id)->get(['product_code','product_name']) as $old) {
                        $k=$signature($old->product_code,$old->product_name);
                        if (($new[$k]??0)>0) $new[$k]--; else $missing++;
                    }
                } else {
                    $oldKeys=DB::table('tygo_import_documents')->where('batch_id',$previous->id)->pluck('doc_key')->all();
                    $missing=count(array_diff($oldKeys,array_keys($data['documents'])));
                }
            }
        }
        return ['previous_id'=>$previous?(int)$previous->id:null,'previous_cutoff'=>$previous?$previous->source_cutoff:null,'duplicate'=>$duplicate,'missing'=>$missing,'issues'=>$issues];
    }

    public function preview(array $p): array
    {
        $head=DB::table('tygo_import_heads')->where('kind',$p['kind'])->where('scope',$p['scope'])->first();
        $previous=$head && $head->batch_id!==null?DB::table('tygo_import_batches')->where('id',$head->batch_id)->first():null;
        if ($head && $head->batch_id!==null && !$previous) throw new RuntimeException('Referencia de carga anterior inválida.');
        return $this->assess($p,$previous);
    }

    // El head que se vio en la vista previa se comprueba de nuevo bajo bloqueo.
    public function commit(array $p, ?int $expectedHead, bool $allowMissing=false, ?int $userId=null)
    {
        return DB::transaction(function () use ($p,$expectedHead,$allowMissing,$userId) {
            $kind=$p['kind']; $scope=$p['scope']; $data=$p['data'];
            DB::table('tygo_import_heads')->insertOrIgnore(['kind'=>$kind,'scope'=>$scope,'batch_id'=>null]);
            $head=DB::table('tygo_import_heads')->where('kind',$kind)->where('scope',$scope)->lockForUpdate()->first();
            if (!$head) throw new RuntimeException('No se pudo bloquear el ámbito.');
            $actual=$head->batch_id===null?null:(int)$head->batch_id;
            if ($actual!==$expectedHead) throw new RuntimeException('La carga vigente cambió desde la vista previa. Vuelve a validar.');
            $previous=$actual===null?null:DB::table('tygo_import_batches')->where('id',$actual)->first();
            if ($actual!==null&&!$previous) throw new RuntimeException('Referencia de carga anterior inválida.');
            $check=$this->assess($p,$previous);
            if ($check['duplicate']) return 'sin_cambios';
            if ($check['issues']) throw new RuntimeException(implode(' ',$check['issues']));
            if ($check['missing']>0 && !$allowMissing) {
                throw new RuntimeException('Faltan '.$check['missing'].' registros de la carga vigente. Revisa la exportación completa y las correcciones.');
            }
            $data['summary']['ausentes_autorizados']=$check['missing'];
            $batch=DB::table('tygo_import_batches')->insertGetId([
                'kind'=>$kind,'scope'=>$scope,'filename'=>$p['filename'],'sha256'=>$p['sha'],
                'source_cutoff'=>$p['cut'],'imported_at'=>(new DateTimeImmutable('now',new DateTimeZone('America/Lima')))->format('Y-m-d H:i:s'),
                'summary'=>$this->reader->json($data['summary']),'imported_by'=>$userId
            ]);
            foreach ($data['documents'] as $d) {
                $doc=DB::table('tygo_import_documents')->insertGetId($d['header']+['batch_id'=>$batch,'payload'=>$this->reader->json($d['header'])]);
                foreach (array_chunk($d['lines'],200) as $chunk) {
                    DB::table('tygo_import_lines')->insert(array_map(fn($l)=>$l+['document_id'=>$doc],$chunk));
                }
            }
            foreach (array_chunk($data['stock'],200) as $chunk) {
                DB::table('tygo_import_stock')->insert(array_map(fn($s)=>$s+['batch_id'=>$batch],$chunk));
            }
            DB::table('tygo_import_heads')->where('kind',$kind)->where('scope',$scope)->update(['batch_id'=>$batch]);
            return $batch;
        },3);
    }
}
