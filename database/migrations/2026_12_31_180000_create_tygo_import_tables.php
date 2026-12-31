<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tygo_import_batches', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 16);
            $t->string('scope', 7);
            $t->string('filename');
            $t->char('sha256', 64);
            $t->dateTime('source_cutoff'); // Lima; no conversion implicita
            $t->dateTime('imported_at');
            $t->json('summary');
            $t->index(['kind', 'scope', 'source_cutoff'], 'tygo_batch_scope_cutoff');
        });
        Schema::create('tygo_import_heads', function (Blueprint $t) {
            $t->string('kind', 16);
            $t->string('scope', 7);
            $t->foreignId('batch_id')->nullable()->constrained('tygo_import_batches')->restrictOnDelete();
            $t->primary(['kind', 'scope']);
        });
        Schema::create('tygo_import_documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('batch_id')->constrained('tygo_import_batches')->restrictOnDelete();
            $t->char('doc_key', 64);
            $t->string('doc_type', 80);
            $t->string('doc_number', 150);
            $t->date('issued_on');
            $t->string('branch', 255);
            $t->string('currency', 30);
            $t->string('party_code', 80)->nullable();
            $t->string('party_name', 255)->nullable();
            $t->string('responsible', 255)->nullable();
            $t->string('source_status', 255)->nullable();
            $t->string('classification', 40);
            $t->decimal('total_source', 20, 8);
            $t->json('payload');
            $t->unique(['batch_id', 'doc_key'], 'tygo_document_unique');
            $t->index(['batch_id', 'issued_on', 'classification'], 'tygo_document_date');
        });
        Schema::create('tygo_import_lines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('document_id')->constrained('tygo_import_documents')->restrictOnDelete();
            $t->unsignedInteger('line_no');
            $t->string('product_code', 120);
            $t->string('product_name', 500);
            $t->decimal('quantity', 20, 8);
            $t->decimal('unit_price_source', 20, 8);
            $t->decimal('line_total_source', 20, 8);
            $t->json('payload');
            $t->unique(['document_id', 'line_no'], 'tygo_document_line');
            $t->index('product_code');
        });
        Schema::create('tygo_import_stock', function (Blueprint $t) {
            $t->id();
            $t->foreignId('batch_id')->constrained('tygo_import_batches')->restrictOnDelete();
            $t->unsignedInteger('row_no');
            $t->string('product_code', 120);
            $t->string('product_name', 500);
            $t->string('brand', 255)->nullable();
            $t->string('category', 255)->nullable();
            $t->string('unit', 80);
            $t->string('currency', 30);
            $t->string('source_status', 80);
            $t->decimal('stock_min', 20, 8);
            $t->decimal('stock_actual', 20, 8);
            $t->decimal('sale_price', 20, 8);
            $t->decimal('cost_price', 20, 8);
            $t->boolean('ambiguous_code');
            $t->json('payload');
            $t->unique(['batch_id', 'row_no'], 'tygo_stock_row');
            $t->index(['batch_id', 'product_code'], 'tygo_stock_code');
        });
    }
    public function down()
    {
        Schema::dropIfExists('tygo_import_stock');
        Schema::dropIfExists('tygo_import_lines');
        Schema::dropIfExists('tygo_import_documents');
        Schema::dropIfExists('tygo_import_heads');
        Schema::dropIfExists('tygo_import_batches');
    }
};
