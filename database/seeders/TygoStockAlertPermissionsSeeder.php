<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TygoStockAlertPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $key='browse_tygo_stock_alerts';
        if (!DB::table('permissions')->where('key',$key)->exists()) {
            DB::table('permissions')->insert(['key'=>$key,'table_name'=>null,'created_at'=>now(),'updated_at'=>now()]);
        }
    }
}
