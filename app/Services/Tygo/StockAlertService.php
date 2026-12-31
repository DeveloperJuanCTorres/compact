<?php
namespace App\Services\Tygo;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\DB;

/**
 * Sólo consulta el inventario externo vigente; no modifica existencias ni genera compras.
 * La identidad coincide con la implementada en Fase 2A.
 */
class StockAlertService
{
    public function __construct(private SupplierStockCatalog $catalog) {}

    public const LABELS=[
        'negativo'=>'Stock negativo','agotado'=>'Agotado','bajo'=>'Bajo el mínimo',
        'minimo'=>'En el mínimo','normal'=>'Sin alerta',
    ];

    public function snapshot(int $margin=25): array
    {
        if ($margin<1 || $margin>100) throw new \InvalidArgumentException('Margen fuera de rango.');
        $batch=DB::table('tygo_import_heads as h')->join('tygo_import_batches as b','b.id','=','h.batch_id')
            ->where('h.kind','stock')->where('h.scope','actual')->where('b.kind','stock')->where('b.scope','actual')
            ->select('b.id','b.source_cutoff','b.imported_at')->first();
        $counts=['negativo'=>0,'agotado'=>0,'bajo'=>0,'minimo'=>0,'normal'=>0,'total'=>0,'alertas'=>0,
            'sin_minimo'=>0,'alertas_sin_minimo'=>0,'identidad_ambigua'=>0,'alertas_sin_proveedor'=>0,'sugeribles'=>0];
        if (!$batch) return ['batch'=>null,'rows'=>collect(),'categories'=>collect(),'counts'=>$counts,'stale'=>false,'age_hours'=>null,'margin'=>$margin];

        // Conservar cada fila del inventario por separado. Importador cambia el puntero pero nunca borra lotes.
        $stock=DB::table('tygo_import_stock')->where('batch_id',$batch->id)->orderBy('product_name')
            ->get(['id','product_code','product_name','brand','unit','category','stock_actual','stock_min','source_status','ambiguous_code']);
        $groups=$stock->groupBy(fn($r)=>$this->catalog->identity($r));

        // Sólo proveedores y relaciones activas. No mezclar precios de distintas monedas.
        $keys=$groups->keys()->all();
        $supplierRows=collect();
        foreach(array_chunk($keys,500) as $chunk) {
            $supplierRows=$supplierRows->concat(DB::table('tygo_supplier_products as p')->join('tygo_suppliers as s','s.id','=','p.supplier_id')
                ->where('p.active',1)->where('s.active',1)->whereIn('p.product_identity',$chunk)
                ->select('p.id as link_id','p.product_identity','p.supplier_id','s.legal_name','s.trade_name','p.reference_price','p.currency','p.price_as_of','p.min_order_qty','p.lead_days','s.lead_days as supplier_lead_days')
                ->orderBy('s.legal_name')->get());
        }
        $offersByKey=$supplierRows->groupBy('product_identity');
        $rows=$stock->map(function($r)use($margin,$groups,$offersByKey,&$counts){
            $key=$this->catalog->identity($r);
            $qty=(float)$r->stock_actual; $min=(float)$r->stock_min;
            // Clasificaciones mutuamente excluyentes. Min<=0 no es mínimo configurado.
            // Comparar cantidades en la unidad de medida informada por el reporte.
            $status=$qty<0?'negativo':($qty==0?'agotado':($min>0&&$qty<$min?'bajo':($min>0&&$qty==$min?'minimo':'normal')));
            $alert=$status!=='normal';
            $ambiguous=$groups->get($key)->count()!==1;
            $offers=$ambiguous?collect():$offersByKey->get($key,collect());
            $recommended=null; $target=null; $reason=null;
            if ($ambiguous) $reason='Identidad duplicada: revisar en Keyfacil.';
            elseif ($qty<0) $reason='Verificar inventario negativo antes de comprar.';
            elseif ($min<=0) $reason='Definir un mínimo mayor que cero.';
            elseif ($alert) {
                // Regla inicial, redondeada a unidades de medida completas del reporte.
                $target=max(ceil($min*(1+$margin/100)),ceil($min+1));
                $recommended=max(0,ceil($target-$qty));
            }
            $counts['total']++;$counts[$status]++;
            if($min<=0)$counts['sin_minimo']++;
            if($ambiguous)$counts['identidad_ambigua']++;
            if($alert){
                $counts['alertas']++;
                if($min<=0)$counts['alertas_sin_minimo']++;
                if($offers->isEmpty())$counts['alertas_sin_proveedor']++;
            }
            if($recommended!==null)$counts['sugeribles']++;
            // Estado de proveedor es informativo; oferta no garantiza disponibilidad.
            return [
                'id'=>(int)$r->id,'key'=>$key,'code'=>$r->product_code,'name'=>$r->product_name,
                'brand'=>$r->brand,'unit'=>$r->unit,'category'=>$r->category,
                'stock'=>$r->stock_actual,'minimum'=>$r->stock_min,'source_status'=>$r->source_status,
                'status'=>$status,'alert'=>$alert,'no_minimum'=>$min<=0,'identity_ambiguous'=>$ambiguous,
                'code_repeated'=>(bool)$r->ambiguous_code,'target'=>$target,'suggested'=>$recommended,'reason'=>$reason,
                'offers'=>$offers->values(),
            ];
        });
        $priorities=['negativo'=>0,'agotado'=>1,'bajo'=>2,'minimo'=>3,'normal'=>4];
        $rows=$rows->sortBy(fn($r)=>sprintf('%d_%s_%010d',$priorities[$r['status']],mb_strtoupper((string)$r['name'],'UTF-8'),$r['id']))->values();
        $zone=new DateTimeZone('America/Lima');
        $cutoff=new DateTimeImmutable($batch->source_cutoff,$zone);
        $age=(new DateTimeImmutable('now',$zone))->getTimestamp()-$cutoff->getTimestamp();
        return ['batch'=>$batch,'rows'=>$rows,'counts'=>$counts,'categories'=>$stock->pluck('category')->filter()->unique()->sort()->values(),
            'margin'=>$margin,'stale'=>$age>12*3600||$age< -300,'age_hours'=>round($age/3600,1)];
    }
}
