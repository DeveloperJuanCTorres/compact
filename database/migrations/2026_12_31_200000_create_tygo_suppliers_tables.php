<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tygo_suppliers', function(Blueprint $t) {
            $t->id();
            $t->string('document_type',12)->default('RUC');
            $t->string('document_number',40)->nullable();
            $t->string('legal_name',255);
            $t->string('trade_name',255)->nullable();
            $t->string('contact_name',255)->nullable();
            $t->string('phone',60)->nullable();
            $t->string('email',255)->nullable();
            $t->string('address',500)->nullable();
            $t->string('payment_terms',255)->nullable();
            $t->unsignedSmallInteger('lead_days')->nullable();
            $t->text('notes')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
            $t->unique(['document_type','document_number'],'tygo_supplier_doc');
            $t->index(['active','legal_name']);
        });
        Schema::create('tygo_supplier_products', function(Blueprint $t) {
            $t->id();
            $t->foreignId('supplier_id')->constrained('tygo_suppliers')->restrictOnDelete();
            // Huella de atributos de identidad; no apunta a una fila que cambia con cada importación.
            $t->char('product_identity',64);
            $t->string('product_code',120);
            $t->string('product_name',500);
            $t->string('brand',255)->nullable();
            $t->string('unit',80);
            $t->string('supplier_code',120)->nullable();
            $t->decimal('reference_price',18,4)->nullable();
            $t->string('currency',3)->nullable();
            $t->date('price_as_of')->nullable();
            $t->decimal('min_order_qty',18,4)->nullable();
            $t->unsignedSmallInteger('lead_days')->nullable();
            $t->text('notes')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
            $t->unique(['supplier_id','product_identity'],'tygo_supplier_product_unique');
            $t->index(['product_identity','active'],'tygo_product_suppliers');
        });
    }

    public function down() {
        Schema::dropIfExists('tygo_supplier_products');
        Schema::dropIfExists('tygo_suppliers');
    }
};
