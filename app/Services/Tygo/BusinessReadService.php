<?php

namespace App\Services\Tygo;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\DB;

class BusinessReadService
{
    public function __construct(private StockAlertService $stock) {}

    private function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('now',new DateTimeZone('America/Lima'));
    }

    private function heads()
    {
        return DB::table('tygo_import_heads as h')
            ->join('tygo_import_batches as b','b.id','=','h.batch_id')
            ->whereColumn('h.kind','b.kind')->whereColumn('h.scope','b.scope')
            ->select('b.id','b.kind','b.scope','b.source_cutoff','b.imported_at','b.summary');
    }

    public function status(array $scopes): array
    {
        $sources = [];
        foreach (['ventas','compras','stock'] as $kind) {
            if (!in_array($kind.'.read',$scopes,true)) continue;
            $batch = $this->heads()->where('h.kind',$kind)
                ->orderByDesc('h.scope')->first();
            $sources[$kind] = $batch ? [
                'batch_id'=>(int)$batch->id,'scope'=>$batch->scope,
                'cutoff'=>$batch->source_cutoff,'imported_at'=>$batch->imported_at,
                'age_hours'=>round(($this->now()->getTimestamp()-(new DateTimeImmutable(
                    $batch->source_cutoff,new DateTimeZone('America/Lima')))->getTimestamp())/3600,1),
            ] : null;
        }
        return $sources;
    }

    private function selection(string $kind, string $from, string $to): array
    {
        if (!in_array($kind,['ventas','compras'],true)) throw new \InvalidArgumentException('Origen inválido.');
        $now = $this->now();
        $months = ApiRules::months($from,$to,$now->format('Y-m-d'));
        $heads = $this->heads()->where('h.kind',$kind)
            ->whereIn('h.scope',array_column($months,'month'))->get()->keyBy('scope');
        $coverage=[]; $ids=[]; $complete=true;
        foreach ($months as $m) {
            $batch=$heads->get($m['month']);
            $cutoff=$batch ? $batch->source_cutoff : null;
            $state = 'sin_lote';
            if ($batch) {
                $stamp = new DateTimeImmutable($cutoff,new DateTimeZone('America/Lima'));
                if ($stamp->getTimestamp()>$now->getTimestamp()+300) $state='corte_futuro';
                elseif (substr($cutoff,0,10)<$m['from']) $state='sin_cobertura';
                else {
                    $state=$cutoff >= $m['to'].' 23:59:59' ? 'completo' : 'parcial';
                    $ids[]=(int)$batch->id;
                }
            }
            if ($state!=='completo') $complete=false;
            $summary=$batch ? json_decode($batch->summary,true) : [];
            $coverage[]=$m+[
                'state'=>$state,'batch_id'=>$batch ? (int)$batch->id : null,
                'cutoff'=>$cutoff,'diferencias_total_lote'=>$summary['diferencias_total']??null,
            ];
        }
        return ['from'=>$from,'to'=>$to,'complete'=>$complete,'has_data'=>(bool)$ids,
            'coverage'=>$coverage,'ids'=>$ids];
    }

    public function documents(string $kind, string $from, string $to): array
    {
        $selection=$this->selection($kind,$from,$to);
        $ids=$selection['ids'];
        $coverage=$selection['coverage'];
        $complete=$selection['complete'];
        $base=DB::table('tygo_import_documents')
            ->whereIn('batch_id',$ids)->whereBetween('issued_on',[$from,$to]);
        $rows = !$ids ? collect() : (clone $base)
            ->select('classification','currency','source_status')
            ->selectRaw('COUNT(*) AS documents, SUM(total_source) AS total')
            ->groupBy('classification','currency','source_status')
            ->orderBy('classification')->orderBy('currency')->orderBy('source_status')->get();
        $groups=[]; $count=0;
        foreach ($rows as $r) {
            $count+=(int)$r->documents;
            $money=$kind==='ventas' || $r->classification==='factura_compra';
            $groups[]=[
                'class'=>$r->classification,
                'original_currency'=>$r->currency,
                'amount_currency'=>$money ? ($kind==='ventas' ? 'PEN' : $r->currency) : null,
                'source_status'=>$r->source_status,
                'accepted_sunat'=>$kind==='ventas' && ApiRules::acceptedStatus((string)$r->source_status),
                'documents'=>(int)$r->documents,
                'source_amount'=>$money ? (string)$r->total : null,
            ];
        }
        // Chart series contains only accepted comprobantes or purchase invoices, by day and currency.
        $daily=[];
        if ($ids) {
            $series=(clone $base)
                ->where('classification',$kind==='ventas'?'comprobante':'factura_compra')
                ->select('issued_on','currency','source_status')
                ->selectRaw('COUNT(*) AS documents, SUM(total_source) AS amount')
                ->groupBy('issued_on','currency','source_status')->orderBy('issued_on')->get();
            foreach ($series as $r) {
                if ($kind==='ventas' && !ApiRules::acceptedStatus((string)$r->source_status)) continue;
                $daily[]=['date'=>$r->issued_on,'currency'=>$kind==='ventas'?'PEN':$r->currency,
                    'documents'=>(int)$r->documents,'amount'=>(string)$r->amount];
            }
        }
        return [
            'from'=>$from,'to'=>$to,'complete'=>$complete,'has_data'=>(bool)$ids,
            'coverage'=>$coverage,'documents'=>$ids ? $count : null,'groups'=>$groups,'daily'=>$daily,
            'amount_rule'=>$kind==='ventas'
                ? 'TOTAL COMPROBANTE (S/) del reporte, una vez por documento. Facturas/boletas aceptadas, notas de venta, notas de crédito y proformas se muestran separadas. No equivale a ventas netas; no deducir notas de crédito sin conciliación.'
                : 'TOTAL de cabecera por factura de compra, por moneda. No sumar ingresos/salidas de almacén ni órdenes de compra como compras. Revisar diferencias entre cabeceras y líneas del lote.',
        ];
    }

    public function topProducts(string $from,string $to,string $metric,int $limit): array
    {
        if (!in_array($metric,['cantidad','importe'],true) || $limit<1 || $limit>20) {
            throw new \InvalidArgumentException('Ranking inválido.');
        }
        $selection=$this->selection('ventas',$from,$to);
        $ids=$selection['ids'];
        unset($selection['ids']);
        $items=collect(); $eligible=0;
        if ($ids) {
            // Same batch snapshots, same date and SUNAT rule as sales summary.
            $docs=DB::table('tygo_import_documents')
                ->whereIn('batch_id',$ids)->whereBetween('issued_on',[$from,$to])
                ->where('classification','comprobante');
            $statuses=(clone $docs)->distinct()->pluck('source_status')
                ->filter(fn($s)=>ApiRules::acceptedStatus((string)$s))->values()->all();
            if ($statuses) {
                $docs->whereIn('source_status',$statuses);
                // Keep code + description + unit together. No conversion among units or variants.
                // UNIDAD is the original Keyfacil sales export header stored in the line payload.
                $unit="COALESCE(NULLIF(TRIM(JSON_UNQUOTE(JSON_EXTRACT(l.payload, '$.UNIDAD'))), ''), 'Sin unidad')";
                $lines=DB::table('tygo_import_lines as l')
                    ->joinSub($docs->select('id'),'d',fn($join)=>$join->on('d.id','=','l.document_id'));
                $eligible=(clone $lines)->count();
                $rank=$metric==='cantidad'?'quantity':'amount';
                $productRows=$lines->select(
                    'l.product_code as code','l.product_name as name',
                    'l.quantity','l.line_total_source'
                )->selectRaw($unit.' AS unit');

                $items=DB::query()->fromSub($productRows,'r')
                    ->select('r.code','r.name','r.unit')
                    ->selectRaw('SUM(r.quantity) AS quantity, SUM(r.line_total_source) AS amount, COUNT(*) AS line_count')
                    ->groupBy('r.code','r.name','r.unit')
                    ->havingRaw('SUM(r.'.($metric==='cantidad'?'quantity':'line_total_source').') > 0')
                    ->orderByDesc($rank)->orderBy('code')->orderBy('name')->orderBy('unit')
                    ->limit($limit)->get()->values()->map(fn($r)=>[
                        'code'=>$r->code,'name'=>$r->name,'unit'=>$r->unit,
                        'quantity'=>(string)$r->quantity,'amount'=>(string)$r->amount,
                        'currency'=>'PEN','lines'=>(int)$r->line_count,
                    ]);
            }
        }
        return $selection+['metric'=>$metric,'limit'=>$limit,'eligible_lines'=>$eligible,
            'items'=>$items,'note'=>'Facturas y boletas aceptadas por SUNAT; importe de línea en soles. Excluye notas de venta, créditos y proformas; no es venta neta ni margen. La cantidad corresponde a la unidad reportada (no se convierten cajas, pares, unidades, etc.). Se separan código, descripción y unidad.'];
    }

    public function inventory(string $q, string $state, int $margin, int $page, int $limit, bool $includeSuppliers): array
    {
        $snap = $this->stock->snapshot($margin);
        $rows=$snap['rows']->filter(fn($r)=>($state==='todos' ||
            ($state==='alertas' ? $r['alert'] : $r['status']===$state)) &&
            ApiRules::matches($q,[$r['code'],$r['name'],$r['brand'],$r['unit'],$r['category']]));
        $total=$rows->count();
        $items=$rows->forPage($page,$limit)->values()->map(function($r)use($includeSuppliers){
            $base=[
                'id'=>$r['id'],'code'=>$r['code'],'name'=>$r['name'],'brand'=>$r['brand'],
                'unit'=>$r['unit'],'category'=>$r['category'],'stock'=>(string)$r['stock'],
                'minimum'=>(string)$r['minimum'],'status'=>$r['status'],
                'identity_ambiguous'=>$r['identity_ambiguous'],'code_repeated'=>$r['code_repeated'],
                'no_minimum'=>$r['no_minimum'],'target'=>$r['target'],'suggested'=>$r['suggested'],
                'reason'=>$r['reason'],
            ];
            if($includeSuppliers){
                $base['supplier_count']=$r['offers']->count();
                $base['suppliers']=$r['offers']->take(20)->map(fn($s)=>[
                    'id'=>(int)$s->supplier_id,'legal_name'=>$s->legal_name,'trade_name'=>$s->trade_name,
                    'reference_price'=>$s->reference_price,'currency'=>$s->currency,
                    'price_as_of'=>$s->price_as_of,'min_order_qty'=>$s->min_order_qty,
                    'lead_days'=>$s->lead_days??$s->supplier_lead_days,
                ])->values();
            }
            return $base;
        });
        $counts=$snap['batch'] ? $snap['counts'] : null;
        if (!$includeSuppliers && $counts) unset($counts['alertas_sin_proveedor']);
        return [
            'has_data'=>$snap['batch']!==null,
            'batch_id'=>$snap['batch'] ? (int)$snap['batch']->id : null,
            'cutoff'=>$snap['batch']->source_cutoff??null,'stale'=>$snap['stale'],'age_hours'=>$snap['age_hours'],
            'counts'=>$counts,'margin'=>$margin,
            'total'=>$snap['batch'] ? $total : null,'page'=>$page,'limit'=>$limit,'items'=>$items,
        ];
    }

    public function suppliers(string $q, int $page, int $limit): array
    {
        // All names come from the actual supplier registry. Do not expose personal contacts or notes.
        $suppliers=DB::table('tygo_suppliers')->where('active',true)
            ->orderBy('legal_name')->orderBy('id')
            ->get(['id','legal_name','trade_name','lead_days','payment_terms'])
            ->filter(fn($r)=>ApiRules::matches($q,[$r->legal_name,$r->trade_name]))->values();
        return [
            'total'=>$suppliers->count(),'page'=>$page,'limit'=>$limit,
            'items'=>$suppliers->forPage($page,$limit)->values(),
        ];
    }

    private function orderSelect($query)
    {
        return $query->select('id','status','fulfillment_status','total')
            ->selectRaw('UNIX_TIMESTAMP(created_at) AS created_epoch');
    }

    private function orderMoney($value): ?string
    {
        return is_numeric($value) && is_finite((float)$value) ? number_format((float)$value,2,'.','') : null;
    }

    private function orderRow($row): array
    {
        $date = $row->created_epoch === null ? null :
            (new DateTimeImmutable('@'.(int)$row->created_epoch))->setTimezone(new DateTimeZone('America/Lima'))->format(DATE_ATOM);
        return ['id'=>(int)$row->id,'payment_status'=>$row->status,
            'fulfillment_status'=>$row->fulfillment_status,'total'=>$this->orderMoney($row->total),
            'currency'=>config('tygo_api.orders_currency'),'created_at'=>$date];
    }

    public function orders(string $from,string $to,string $status,int $page,int $limit): array
    {
        ApiRules::months($from,$to,$this->now()->format('Y-m-d'));
        $zone=new DateTimeZone('America/Lima');
        $start=(new DateTimeImmutable($from.' 00:00:00',$zone))->getTimestamp();
        $end=(new DateTimeImmutable($to.' 00:00:00',$zone))->modify('+1 day')->getTimestamp();
        // MySQL TIMESTAMP + FROM_UNIXTIME uses the connection time zone consistently.
        $q=DB::table('orders')->whereRaw('created_at >= FROM_UNIXTIME(?) AND created_at < FROM_UNIXTIME(?)',[$start,$end]);
        if ($status !== '') $q->where('status',$status);
        $counts=(clone $q)->select('status')->selectRaw('COUNT(*) AS total')
            ->groupBy('status')->get();
        $total=(clone $q)->count();
        $items=$this->orderSelect($q)->orderByDesc('created_at')->orderByDesc('id')
            ->forPage($page,$limit)->get()->map(fn($r)=>$this->orderRow($r));
        return ['from'=>$from,'to'=>$to,'total'=>$total,'page'=>$page,'limit'=>$limit,
            'by_payment_status'=>$counts,'items'=>$items,
            'note'=>'Pedidos web registrados. No son ventas facturadas de Keyfacil. Estado de pago y despacho son independientes.'];
    }

    public function orderDetail(?int $id,int $page,int $limit): ?array
    {
        $q=$this->orderSelect(DB::table('orders'));
        $order=$id===null ? $q->whereNotNull('created_at')->orderByDesc('created_at')->orderByDesc('id')->first()
            : $q->where('id',$id)->first();
        if(!$order) return null;
        $lines=DB::table('order_items')->where('order_id',$order->id);
        $total=(clone $lines)->count();
        $items=$lines->orderBy('id')->forPage($page,$limit)
            ->get(['product_name','quantity','product_price','subtotal'])->map(fn($r)=>[
                'name'=>$r->product_name,'quantity'=>$r->quantity,
                'unit_price'=>$this->orderMoney($r->product_price),'subtotal'=>$this->orderMoney($r->subtotal),
            ]);
        return ['order'=>$this->orderRow($order),'line_count'=>$total,'page'=>$page,'limit'=>$limit,
            'items'=>$items];
    }

    private function alertDevice(string $id)
    {
        $d=DB::table('tygo_api_devices')->where('id',$id)->lockForUpdate()->first();
        $scopes=$d ? json_decode($d->scopes,true) : null;
        if(!$d || !$d->active || !$d->alerts_enabled || $d->expires_at<=gmdate('Y-m-d H:i:s')
            || !is_array($scopes) || !in_array('pedidos.alertas',$scopes,true)
            || !in_array('pedidos.read',$scopes,true) || !config('tygo_api.paid_statuses')) return null;
        return $d;
    }

    public function pendingAlerts(string $deviceId): ?array
    {
        return DB::transaction(function()use($deviceId){
            $d=$this->alertDevice($deviceId);
            if(!$d) return null;
            // Do not advance a max-id cursor: late payments of newer PENDING orders remain eligible.
            // Only acknowledged rows are suppressed; no historical order before activation.
            $q=DB::table('orders')
                ->where('orders.id','>',$d->alerts_from_order_id)
                ->whereIn('orders.status',config('tygo_api.paid_statuses'))
                ->whereNotExists(function($q)use($deviceId){
                    $q->selectRaw('1')->from('tygo_api_order_deliveries as delivery')
                        ->whereColumn('delivery.order_id','orders.id')->where('delivery.device_id',$deviceId);
                });
            $items=$this->orderSelect($q)->orderBy('id')->limit(10)->get()->map(function($r){
                return ['event_id'=>'web-order:'.$r->id,'type'=>'order_paid','order'=>$this->orderRow($r)];
            });
            return ['items'=>$items,'limit'=>10];
        },3);
    }

    public function acknowledge(string $deviceId,int $id): ?bool
    {
        return DB::transaction(function()use($deviceId,$id){
            $d=$this->alertDevice($deviceId);
            if(!$d) return null;
            if($id<=$d->alerts_from_order_id || !DB::table('orders')->where('id',$id)->exists()) return false;
            // Idempotent per device; does not write to orders or order_items.
            DB::table('tygo_api_order_deliveries')->insertOrIgnore([
                'device_id'=>$deviceId,'order_id'=>$id,'acknowledged_at'=>gmdate('Y-m-d H:i:s'),
            ]);
            return true;
        },3);
    }

    public function quotations(): array
    {
        $counts=DB::table('tygo_rfqs')->select('status')
            ->selectRaw('COUNT(*) AS total')->groupBy('status')->orderBy('status')->get();
        $awards=DB::table('tygo_rfq_awards')->select('status')
            ->selectRaw('COUNT(*) AS total')->groupBy('status')->orderBy('status')->get();
        $responses=DB::table('tygo_rfq_responses')->where('current_slot',1)->count();
        return ['requests_by_status'=>$counts,'awards_by_status'=>$awards,'current_responses'=>$responses,
            'note'=>'La aprobación de una oferta no equivale a una orden de compra ni a una recepción de inventario.'];
    }
}
