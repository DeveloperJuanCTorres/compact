<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TygoSupplierPermissionsSeeder extends Seeder {
    public function run(): void {
        foreach (['browse_tygo_suppliers','add_tygo_suppliers','edit_tygo_suppliers'] as $key) {
            if (!DB::table('permissions')->where('key',$key)->exists()) {
                DB::table('permissions')->insert(['key'=>$key,'table_name'=>null,'created_at'=>now(),'updated_at'=>now()]);
            }
        }
    }
}
