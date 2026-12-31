<?php
namespace App\Services\Tygo;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RfqResponseService {
    public function __construct(private StockAlertService $alerts) {}
    private function fail(string $message): void {
        throw ValidationException::withMessages(['cotizacion'=>$message]);
    }
    private function time() { return now('America/Lima'); }
    public static function validStatus($rfq): bool {
        return $rfq && in_array($rfq->status,['lista','enviada'],true);
    }
    public function record(int $id,array $input,int $actor): int {
        return DB::transaction(function()use($id,$input,$actor) {
            $rfq=DB::table('tygo_rfqs')->where('id',$id)->lockForUpdate()->first();
            abort_unless($rfq,404);
            $prior=DB::table('tygo_rfq_responses')->where('request_key',$input['request_key'])->lockForUpdate()->first();
            if($prior) {
                if((int)$prior->rfq_id!==$id||(int)$prior->recorded_by!==$actor)$this->fail('Sesión de registro inválida.');
                return (int)$prior->id;
            }
            if(!self::validStatus($rfq))$this->fail('La solicitud debe estar lista o enviada; no puede estar cancelada.');
            if(DB::table('tygo_rfq_awards')->where('rfq_id',$id)->where('status','aprobada')->lockForUpdate()->first())
                $this->fail('Esta solicitud tiene una selección activa. Ciérrala o revócala antes de registrar otra revisión.');
            $current=DB::table('tygo_rfq_responses')->where('rfq_id',$id)->where('current_slot',1)->lockForUpdate()->first();
            if((int)($current->id??0)!==(int)$input['previous_id'])
                $this->fail('Ya existe otra revisión. Vuelve al formulario y verifica la última respuesta.');
            $lines=DB::table('tygo_rfq_lines')->where('rfq_id',$id)->orderBy('id')->get();
            if($lines->isEmpty()||$lines->count()!==count($input['lines']))
                $this->fail('La respuesta debe incluir todas las líneas de la solicitud, incluso las no cotizadas.');
            $data=[];
            foreach($lines as $line) {
                $v=$input['lines'][(int)$line->id]??null;
                if(!is_array($v))$this->fail('Falta una línea de la solicitud original.');
                $qty=(int)$v['qty'];
                if($qty===0) {
                    $data[]=['rfq_line_id'=>$line->id,'offered_qty'=>0,'notes'=>$v['notes']??null];
                    continue;
                }
                foreach(['price','mode','rate','extra','lead','scope'] as $field) {
                    if(!isset($v[$field])||$v[$field]==='')$this->fail('Completa precio, impuestos, costos adicionales, plazo y condiciones por producto cotizado.');
                }
                try { $calc=RfqOfferMath::calculate($qty,(string)$v['price'],(string)$v['mode'],(string)$v['rate'],(string)$v['extra']); }
                catch(\InvalidArgumentException $e) { $this->fail($line->product_code.': '.$e->getMessage()); }
                $data[]=$calc+['rfq_line_id'=>$line->id,'offered_qty'=>$qty,'independent_terms'=>$v['scope']==='independiente','lead_days'=>(int)$v['lead'],'notes'=>$v['notes']??null];
            }
            $now=$this->time();
            if($current)DB::table('tygo_rfq_responses')->where('id',$current->id)->update(['current_slot'=>null,'updated_at'=>$now]);
            $rid=DB::table('tygo_rfq_responses')->insertGetId([
                'rfq_id'=>$id,'revision'=>(int)($current->revision??0)+1,'request_key'=>$input['request_key'],'current_slot'=>1,
                'received_on'=>$input['received_on'],'valid_until'=>$input['valid_until'],'currency'=>$input['currency'],
                'external_reference'=>$input['external_reference']??null,'payment_terms'=>$input['payment_terms'],
                'channel'=>$input['channel'],'notes'=>$input['notes']??null,'recorded_by'=>$actor,'created_at'=>$now,'updated_at'=>$now,
            ]);
            foreach($data as $row)DB::table('tygo_rfq_response_lines')->insert($row+['response_id'=>$rid]);
            return (int)$rid;
        },3);
    }
    public function candidate(int $id,bool $lock=false): ?object {
        $query=DB::table('tygo_rfq_response_lines as o')
            ->join('tygo_rfq_responses as h','h.id','=','o.response_id')
            ->join('tygo_rfq_lines as l','l.id','=','o.rfq_line_id')
            ->join('tygo_rfqs as r','r.id','=','h.rfq_id')
            ->join('tygo_rfq_groups as g','g.id','=','r.group_id')
            ->whereColumn('l.rfq_id','r.id')->where('o.id',$id)
            ->select('o.*','h.id as header_id','h.current_slot','h.valid_until','h.currency','h.received_on','h.payment_terms','h.revision',
                'r.id as rfq_id','r.number','r.status as rfq_status','r.supplier_id','r.supplier_name',
                'l.product_identity','l.product_code','l.product_name','l.brand','l.unit','l.requested_qty','l.supplier_link_id',
                'g.reserve_percent','g.batch_id as origin_batch','g.source_cutoff as origin_cutoff');
        if($lock)$query->lockForUpdate();
        return $query->first();
    }
    public function review(int $id,bool $lock=false): array {
        $c=$this->candidate($id,$lock);
        abort_unless($c,404);
        $problems=[];
        if(!in_array($c->rfq_status,['lista','enviada'],true))$problems[]='La solicitud está cancelada o no se ha preparado.';
        if((int)$c->current_slot!==1)$problems[]='Esta revisión fue sustituida por una más reciente.';
        if($c->valid_until<$this->time()->format('Y-m-d'))$problems[]='La oferta venció.';
        if(!RfqOfferMath::comparable($c->offered_qty,$c->requested_qty)||$c->total===null)$problems[]='La cantidad ofrecida no coincide con la solicitada.';
        if(!$c->independent_terms)$problems[]='La oferta depende de un paquete u otras condiciones. Solicita una propuesta independiente para este producto.';
        if($lock)DB::table('tygo_import_heads')->where('kind','stock')->where('scope','actual')->lockForUpdate()->first();
        $snap=$this->alerts->snapshot((int)$c->reserve_percent);
        $stock=$snap['rows']->first(fn($row)=>$row['key']===$c->product_identity);
        if(!$snap['batch']||!$stock||!RfqRules::eligible($stock))$problems[]='El inventario vigente no tiene una alerta de reposición elegible para este producto.';
        $ls=DB::table('tygo_supplier_products')->where('id',$c->supplier_link_id);
        $ss=DB::table('tygo_suppliers')->where('id',$c->supplier_id);
        if($lock){$ls->lockForUpdate();$ss->lockForUpdate();}
        $link=$ls->first();$supplier=$ss->first();
        if(!$supplier||!$supplier->active||!$link||!$link->active
            ||(int)$link->supplier_id!==(int)$c->supplier_id||$link->product_identity!==$c->product_identity)
            $problems[]='El proveedor o vínculo ya no están activos.';
        elseif((float)$c->offered_qty<ceil((float)($link->min_order_qty??0)))
            $problems[]='La cantidad ya no cumple el mínimo vigente del proveedor.';
        $aq=DB::table('tygo_rfq_awards')->where('active_key',$c->product_identity);
        if($lock)$aq->lockForUpdate();
        $active=$aq->first();
        if($active)$problems[]='El producto ya tiene una selección activa (#'.$active->id.'). Ciérrala o revócala primero.';
        if(!defined(RfqService::class.'::GUARD_RFQ_AWARD'))$problems[]='Falta aplicar el parche de compatibilidad de Fase 2C.1.';
        return ['candidate'=>$c,'stock'=>$stock,'snap'=>$snap,'problems'=>$problems,'active'=>$active];
    }
    public function approve(int $line,array $input,int $actor): int {
        $initial=$this->candidate($line);
        abort_unless($initial,404);
        return DB::transaction(function()use($line,$input,$actor,$initial){
            // Mismo orden de bloqueo que la cancelación de la solicitud y el registro de revisiones.
            DB::table('tygo_rfqs')->where('id',$initial->rfq_id)->lockForUpdate()->first();
            $review=$this->review($line,true);
            if($review['problems'])$this->fail(implode(' ',$review['problems']));
            $c=$review['candidate'];$snap=$review['snap'];$stock=$review['stock'];
            if((int)$snap['batch']->id!==(int)$input['batch_id'])$this->fail('El inventario cambió desde la revisión. Vuelve a revisar.');
            if(empty($input['confirm']))$this->fail('Confirma la selección y la revisión de existencias.');
            $now=$this->time();
            return (int)DB::table('tygo_rfq_awards')->insertGetId([
                'rfq_id'=>$c->rfq_id,'response_line_id'=>$c->id,'product_identity'=>$c->product_identity,
                'active_key'=>$c->product_identity,'approval_batch_id'=>$snap['batch']->id,'approval_cutoff'=>$snap['batch']->source_cutoff,
                'approval_stock'=>$stock['stock'],'approval_minimum'=>$stock['minimum'],'approval_suggested'=>$stock['suggested'],
                'stale_ack'=>$snap['stale'],'approved_by'=>$actor,'reason'=>$input['reason'],'status'=>'aprobada',
                'created_at'=>$now,'updated_at'=>$now,
            ]);
        },3);
    }
    public function close(int $award,array $input,int $actor): void {
        $initial=DB::table('tygo_rfq_awards')->where('id',$award)->first();
        abort_unless($initial,404);
        DB::transaction(function()use($award,$input,$actor,$initial){
            DB::table('tygo_rfqs')->where('id',$initial->rfq_id)->lockForUpdate()->first();
            $row=DB::table('tygo_rfq_awards')->where('id',$award)->lockForUpdate()->first();
            if(!$row||$row->status!=='aprobada'||!$row->active_key)$this->fail('La selección ya no está activa.');
            $now=$this->time();
            DB::table('tygo_rfq_awards')->where('id',$award)->update([
                'status'=>$input['action']==='cerrar'?'cerrada':'revocada','active_key'=>null,
                'closed_by'=>$actor,'closed_at'=>$now,'close_reason'=>$input['reason'],'updated_at'=>$now,
            ]);
        },3);
    }
}
