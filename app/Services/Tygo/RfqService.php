<?php
namespace App\Services\Tygo;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RfqService
{
    public const GUARD_RFQ_AWARD = 1;
    public function __construct(private StockAlertService $alerts) {}

    private function fail(string $msg): void {
        throw ValidationException::withMessages(['cotizacion'=>$msg]);
    }
    private function now() { return now('America/Lima'); }

    private function lockStock(): void {
        DB::table('tygo_import_heads')->where('kind','stock')->where('scope','actual')->lockForUpdate()->first();
    }
    private function lockOffer(int $linkId,array $row): array {
        $link=DB::table('tygo_supplier_products')->where('id',$linkId)->lockForUpdate()->first();
        if (!$link || !$link->active || $link->product_identity!==$row['key']) {
            $this->fail('La relación con el proveedor cambió o no corresponde al producto. Repite la selección.');
        }
        $supplier=DB::table('tygo_suppliers')->where('id',$link->supplier_id)->lockForUpdate()->first();
        if (!$supplier || !$supplier->active) $this->fail('El proveedor ya no está activo. Repite la selección.');
        return [$link,$supplier];
    }
    private function checkQty($qty,$link): void {
        try { $minimum=RfqRules::minimumQuantity($link->min_order_qty); }
        catch (\InvalidArgumentException $e) { $this->fail($e->getMessage()); }
        if ((int)$qty<$minimum || (int)$qty>1000000000) {
            $this->fail('La cantidad debe ser como mínimo '.$minimum.' y como máximo 1,000,000,000 unidades del reporte.');
        }
    }
    public function create(array $v,int $actor): int {
        return DB::transaction(function()use($v,$actor) {
            // Bloquea el puntero del inventario. Los lotes históricos son inmutables.
            $this->lockStock();
            $existing=DB::table('tygo_rfq_groups')->where('request_key',$v['request_key'])->lockForUpdate()->first();
            if ($existing) {
                if ((int)$existing->created_by!==$actor) $this->fail('La sesión de selección no es válida.');
                return (int)$existing->id;
            }
            $snap=$this->alerts->snapshot((int)$v['margen']);
            if (!$snap['batch'] || (int)$snap['batch']->id!==(int)$v['batch_id']) {
                $this->fail('El inventario vigente cambió. Vuelve a consultar y seleccionar los productos.');
            }
            if ($snap['stale'] && empty($v['ack_stale'])) {
                $this->fail('El reporte es antiguo o tiene fecha incorrecta. Confirma que conoces el corte para guardar el borrador.');
            }
            $rows=$snap['rows']->keyBy('id');
            $grouped=[];
            $seen=[];
            foreach($v['selected'] as $rowId) {
                $id=(int)$rowId;
                if (isset($seen[$id])) $this->fail('Un producto fue seleccionado más de una vez.');
                $seen[$id]=true;
                $row=$rows->get($id);
                if (!$row || !RfqRules::eligible($row)) $this->fail('Un producto dejó de ser elegible. Actualiza la selección.');
                $linkId=$v['links'][$id]??null;
                $qty=$v['quantities'][$id]??null;
                if (!$linkId || !$qty) $this->fail('Selecciona proveedor y cantidad para cada producto marcado.');
                [$link,$supplier]=$this->lockOffer((int)$linkId,$row);
                $this->checkQty($qty,$link);
                $key=(int)$supplier->id;
                if (!isset($grouped[$key])) $grouped[$key]=['supplier'=>$supplier,'lines'=>[]];
                $grouped[$key]['lines'][]=[
                    'stock_row_id'=>$id,'supplier_link_id'=>$link->id,'product_identity'=>$row['key'],
                    'product_code'=>$row['code'],'product_name'=>$row['name'],'brand'=>$row['brand'],'unit'=>$row['unit'],
                    'supplier_code'=>$link->supplier_code,
                    'stock_actual'=>$row['stock'],'stock_min'=>$row['minimum'],'target_qty'=>$row['target'],
                    'suggested_qty'=>$row['suggested'],'requested_qty'=>(int)$qty,
                    'min_order_qty'=>$link->min_order_qty,'reference_price'=>$link->reference_price,
                    'currency'=>$link->currency,'price_as_of'=>$link->price_as_of,
                    'lead_days'=>$link->lead_days??$supplier->lead_days,
                ];
            }
            if (!$grouped) $this->fail('Selecciona por lo menos un producto.');
            $time=$this->now();
            $groupId=DB::table('tygo_rfq_groups')->insertGetId([
                'request_key'=>$v['request_key'],'created_by'=>$actor,'batch_id'=>$snap['batch']->id,
                'source_cutoff'=>$snap['batch']->source_cutoff,'reserve_percent'=>(int)$v['margen'],
                'stale_ack'=>$snap['stale']&&!empty($v['ack_stale']),'created_at'=>$time,'updated_at'=>$time,
            ]);
            foreach($grouped as $g) {
                $s=$g['supplier'];
                $rfq=DB::table('tygo_rfqs')->insertGetId([
                    'group_id'=>$groupId,'supplier_id'=>$s->id,
                    'supplier_name'=>$s->legal_name,
                    'supplier_document'=>$s->document_number?$s->document_type.' '.$s->document_number:null,
                    'contact_name'=>$s->contact_name,'contact_email'=>$s->email,'contact_phone'=>$s->phone,
                    'notes'=>$v['notes']??null,'status'=>'borrador','updated_by'=>$actor,
                    'created_at'=>$time,'updated_at'=>$time,
                ]);
                DB::table('tygo_rfqs')->where('id',$rfq)->update(['number'=>RfqRules::number((int)$rfq,$time->format('Y'))]);
                foreach($g['lines'] as $line) DB::table('tygo_rfq_lines')->insert($line+['rfq_id'=>$rfq]);
            }
            return (int)$groupId;
        },3);
    }

    public function transition(int $id,array $v,int $actor): void {
        DB::transaction(function()use($id,$v,$actor) {
            $rfq=DB::table('tygo_rfqs')->where('id',$id)->lockForUpdate()->first();
            abort_unless($rfq,404);
            $action=$v['action'];
            if (!RfqRules::allowed($rfq->status,$action)) $this->fail('La acción ya no corresponde al estado actual.');
            $time=$this->now();
            $patch=['updated_by'=>$actor,'updated_at'=>$time];
            if ($action==='preparar') {
                $this->lockStock();
                $g=DB::table('tygo_rfq_groups')->where('id',$rfq->group_id)->first();
                $snap=$this->alerts->snapshot((int)$g->reserve_percent);
                if (!$snap['batch'] || (int)$snap['batch']->id!==(int)$g->batch_id) {
                    $this->fail('Hay un nuevo lote de inventario. Cancela este borrador y genera otro con el reporte vigente.');
                }
                if (empty($v['ack_stale'])) $this->fail('Confirma que verificaste las existencias en Keyfacil antes de preparar el documento.');
                $rows=$snap['rows']->keyBy('id');
                $lines=DB::table('tygo_rfq_lines')->where('rfq_id',$id)->get();
                if ($lines->isEmpty()) $this->fail('La solicitud no tiene productos.');
                foreach($lines as $line) {
                    $r=$rows->get((int)$line->stock_row_id);
                    if (!$r || !RfqRules::eligible($r) || $r['key']!==$line->product_identity) $this->fail('El producto ya no es elegible. Genera otra solicitud.');
                    [$link,$supplier]=$this->lockOffer((int)$line->supplier_link_id,$r);
                    if ((int)$supplier->id!==(int)$rfq->supplier_id) $this->fail('El proveedor cambió. Genera otra solicitud.');
                    $this->checkQty($line->requested_qty,$link);
                    if ($supplier->legal_name!==$rfq->supplier_name || $supplier->email!==$rfq->contact_email) {
                        $this->fail('Cambió el nombre o correo del proveedor. Genera otra solicitud para actualizar sus datos.');
                    }
                }
                $patch+=['status'=>'lista','ready_at'=>$time,'ready_by'=>$actor,'ready_stale_ack'=>$snap['stale']];
            } elseif ($action==='enviar_manual') {
                if (empty($v['confirm_sent'])) $this->fail('Confirma que ya enviaste el documento por un canal externo.');
                $patch+=['status'=>'enviada','sent_at'=>$time,'sent_by'=>$actor];
            } else {
                if (\Illuminate\Support\Facades\Schema::hasTable('tygo_rfq_awards')
                    && DB::table('tygo_rfq_awards')->where('rfq_id',$id)->where('status','aprobada')->lockForUpdate()->first()) {
                    $this->fail('Esta solicitud tiene una selección activa. Revócala o ciérrala en Respuestas de cotización antes de cancelar.');
                }
                if (empty(trim($v['reason']??''))) $this->fail('Indica el motivo de la cancelación.');
                $patch+=['status'=>'cancelada','cancelled_at'=>$time,'cancelled_by'=>$actor,'cancel_reason'=>trim($v['reason'])];
            }
            DB::table('tygo_rfqs')->where('id',$id)->update($patch);
        },3);
    }
}
