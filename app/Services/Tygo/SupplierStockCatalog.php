<?php
namespace App\Services\Tygo;

use Illuminate\Support\Facades\DB;

class SupplierStockCatalog
{
    public function identity($row): string
    {
        $norm=fn($v)=>mb_strtoupper(preg_replace('/\s+/u',' ',trim((string)$v))??trim((string)$v),'UTF-8');
        return hash('sha256',json_encode([$norm($row->product_code),$norm($row->product_name),$norm($row->unit),$norm($row->brand)],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
    }

    public function current(bool $lock=false): array
    {
        $query=DB::table('tygo_import_heads')->where('kind','stock')->where('scope','actual');
        if ($lock) $query->lockForUpdate();
        $head=$query->first();
        $rows=collect();
        $cutoff=null;
        if ($head && $head->batch_id!==null) {
            $batch=DB::table('tygo_import_batches')->where('id',$head->batch_id)->first();
            if ($batch && $batch->kind==='stock' && $batch->scope==='actual') {
                $cutoff=$batch->source_cutoff;
                $rows=DB::table('tygo_import_stock')->where('batch_id',$head->batch_id)
                    ->orderBy('product_name')->get(['id','batch_id','product_code','product_name','brand','unit','stock_actual','stock_min','source_status','ambiguous_code']);
            }
        }
        $index=$rows->groupBy(fn($r)=>$this->identity($r));
        return ['rows'=>$rows,'index'=>$index,'cutoff'=>$cutoff,'batch_id'=>$head->batch_id??null];
    }
}
