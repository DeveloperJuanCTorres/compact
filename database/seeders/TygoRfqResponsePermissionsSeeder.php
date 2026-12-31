<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class TygoRfqResponsePermissionsSeeder extends Seeder {
    public function run(): void {
        foreach(['browse','add','approve'] as $action) {
            $key=$action.'_tygo_rfq_responses';
            if(!DB::table('permissions')->where('key',$key)->exists()) {
                DB::table('permissions')->insert(['key'=>$key,'table_name'=>null,'created_at'=>now(),'updated_at'=>now()]);
            }
        }
    }
}
