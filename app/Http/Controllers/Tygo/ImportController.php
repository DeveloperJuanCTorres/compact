<?php
namespace App\Http\Controllers\Tygo;

use App\Http\Controllers\Controller;
use App\Services\Tygo\KeyfacilImporter;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class ImportController extends Controller
{
    private function actor(bool $write=false)
    {
        $user=Auth::guard(app('VoyagerGuard'))->user();
        abort_unless($user && method_exists($user,'hasPermission') &&
            $user->hasPermission('browse_tygo_imports') &&
            (!$write || $user->hasPermission('add_tygo_imports')),403);
        return $user;
    }

    public function index()
    {
        $user=$this->actor();
        $heads=DB::table('tygo_import_heads as h')->join('tygo_import_batches as b','b.id','=','h.batch_id')
            ->select('b.*')->orderByDesc('h.scope')->get();
        $active=$heads->groupBy('kind')->map->first();
        $history=DB::table('tygo_import_batches as b')->leftJoin('tygo_import_heads as h','h.batch_id','=','b.id')
            ->select('b.*','h.batch_id as active_id')->orderByDesc('b.id')->paginate(20);
        return view('voyager::tygo.imports',[
            'active'=>$active,'history'=>$history,
            'canImport'=>$user->hasPermission('add_tygo_imports'),
            'month'=>now('America/Lima')->format('Y-m')
        ]);
    }

    private function prepare(Request $request, KeyfacilImporter $importer): array
    {
        $v=$request->validate([
            'tipo'=>'required|in:ventas,compras,stock',
            'mes' => [
                'nullable',
                'required_unless:tipo,stock',
                'regex:/^20[0-9]{2}-(0[1-9]|1[0-2])$/D',
            ],
            'corte'=>'required|date_format:Y-m-d H:i:s',
            'archivo'=>'required|file|max:10240',
        ],[
            'archivo.required'=>'Selecciona un archivo XLSX.',
            'archivo.max'=>'El archivo supera los 10 MB.',
            'mes.required_unless'=>'Indica el mes completo.',
            'corte.date_format'=>'Indica la fecha y hora real de exportación.',
        ]);
        $file=$request->file('archivo');
        if (!$file->isValid()||!$file->getRealPath()) throw new RuntimeException('No se recibió un archivo completo.');
        return $importer->prepare($v['tipo'],$file->getRealPath(),$file->getClientOriginalName(),$v['mes']??'',$v['corte']);
    }

    private function binding(array $p,Request $request,$actor): array
    {
        return ['kind'=>$p['kind'],'scope'=>$p['scope'],'cut'=>$p['cut'],'sha'=>$p['sha'],'filename'=>$p['filename'],
            'user'=>(string)$actor->getAuthIdentifier(),'session'=>hash('sha256',$request->session()->getId())];
    }

    private function error(Throwable $e)
    {

        if ($e instanceof \Illuminate\Validation\ValidationException) throw $e;
        if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) throw $e;
        if ($e instanceof DecryptException) return response()->json(['message'=>'Vista previa inválida. Vuelve a validar.'],422);
        if ($e instanceof QueryException) return response()->json(['message'=>'No se pudo consultar o guardar el lote. Revisa la migración y conexión.'],500);
        if (get_class($e)===RuntimeException::class) return response()->json(['message'=>$e->getMessage()],422);
        // No devolver rutas del servidor, datos de documentos, SQL ni credenciales.
        return response()->json(['message'=>'No se pudo procesar el archivo. Tipo: '.class_basename($e)],422);
    }

    public function preview(Request $request,KeyfacilImporter $importer)
    {
        $actor=$this->actor(true);
        try {
            $p=$this->prepare($request,$importer);
            $check=$importer->preview($p);
            $token=null;
            if (!$check['duplicate'] && !$check['issues'] && $check['missing']===0) {
                $token=Crypt::encryptString(json_encode($this->binding($p,$request,$actor)+[
                    'head'=>$check['previous_id'],'expires'=>time()+900
                ],JSON_THROW_ON_ERROR));
            }
            return response()->json(['summary'=>$p['data']['summary'],'check'=>$check,'ticket'=>$token]);
        } catch(Throwable $e) { return $this->error($e); }
    }

    public function confirm(Request $request,KeyfacilImporter $importer)
    {
        $actor=$this->actor(true);
        $request->validate(['ticket'=>'required|string|max:4096','completo'=>'accepted']);
        try {
            $ticket=json_decode(Crypt::decryptString($request->input('ticket')),true,512,JSON_THROW_ON_ERROR);
            if (!is_array($ticket)||($ticket['expires']??0)<time()
                ||($ticket['user']??'')!==(string)$actor->getAuthIdentifier()
                ||($ticket['session']??'')!==hash('sha256',$request->session()->getId())
                ||!array_key_exists('head',$ticket)) throw new RuntimeException('Vista previa vencida o inválida. Vuelve a validar.');
            $p=$this->prepare($request,$importer);
            foreach ($this->binding($p,$request,$actor) as $key=>$value) {
                if (($ticket[$key]??null)!==$value) throw new RuntimeException('El archivo o los parámetros cambiaron. Vuelve a validar.');
            }
            $result=$importer->commit($p,$ticket['head'],false,(int)$actor->getAuthIdentifier());
            return response()->json(['message'=>$result==='sin_cambios'?'Archivo idéntico al vigente.':'Importación completada. Lote N.º '.$result,'batch_id'=>$result]);
        } catch(Throwable $e) { return $this->error($e); }
    }
}
