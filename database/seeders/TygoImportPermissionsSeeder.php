<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TygoImportPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['browse_tygo_imports','add_tygo_imports'] as $key) {
            if (!DB::table('permissions')->where('key',$key)->exists()) {
                DB::table('permissions')->insert(['key'=>$key,'table_name'=>null,'created_at'=>now(),'updated_at'=>now()]);
            }
        }
        // No asignar permisos a roles automáticamente.
    }
}
