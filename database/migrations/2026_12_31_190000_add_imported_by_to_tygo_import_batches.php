<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('tygo_import_batches', function(Blueprint $t) {
            $t->unsignedBigInteger('imported_by')->nullable()->index();
        });
    }
    public function down() {
        Schema::table('tygo_import_batches', function(Blueprint $t) {
            $t->dropIndex(['imported_by']);
            $t->dropColumn('imported_by');
        });
    }
};
