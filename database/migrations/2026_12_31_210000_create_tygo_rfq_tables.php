<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tygo_rfq_groups', function(Blueprint $t) {
            $t->id();
            $t->uuid('request_key')->unique();
            $t->unsignedBigInteger('created_by');
            $t->unsignedBigInteger('batch_id');
            $t->dateTime('source_cutoff');
            $t->unsignedTinyInteger('reserve_percent');
            $t->boolean('stale_ack')->default(false);
            $t->timestamps();
        });
        Schema::create('tygo_rfqs', function(Blueprint $t) {
            $t->id();
            $t->foreignId('group_id')->constrained('tygo_rfq_groups')->restrictOnDelete();
            $t->string('number',40)->nullable()->unique();
            $t->unsignedBigInteger('supplier_id');
            // Snapshot: no cascading deletion of historical procurement documents.
            $t->string('supplier_name',255);
            $t->string('supplier_document',60)->nullable();
            $t->string('contact_name',255)->nullable();
            $t->string('contact_email',255)->nullable();
            $t->string('contact_phone',60)->nullable();
            $t->text('notes')->nullable();
            $t->string('status',20)->default('borrador');
            $t->unsignedBigInteger('updated_by');
            $t->dateTime('ready_at')->nullable();
            $t->unsignedBigInteger('ready_by')->nullable();
            $t->boolean('ready_stale_ack')->default(false);
            $t->dateTime('sent_at')->nullable();
            $t->unsignedBigInteger('sent_by')->nullable();
            $t->dateTime('cancelled_at')->nullable();
            $t->unsignedBigInteger('cancelled_by')->nullable();
            $t->string('cancel_reason',500)->nullable();
            $t->timestamps();
            $t->unique(['group_id','supplier_id']);
            $t->index(['status','created_at']);
        });
        Schema::create('tygo_rfq_lines', function(Blueprint $t) {
            $t->id();
            $t->foreignId('rfq_id')->constrained('tygo_rfqs')->restrictOnDelete();
            $t->unsignedBigInteger('stock_row_id');
            $t->unsignedBigInteger('supplier_link_id');
            $t->char('product_identity',64);
            $t->string('product_code',120);
            $t->string('product_name',500);
            $t->string('brand',255)->nullable();
            $t->string('unit',80);
            $t->string('supplier_code',120)->nullable();
            $t->decimal('stock_actual',24,8);
            $t->decimal('stock_min',24,8);
            $t->decimal('target_qty',24,8);
            $t->decimal('suggested_qty',24,8);
            $t->decimal('requested_qty',18,4);
            $t->decimal('min_order_qty',18,4)->nullable();
            $t->decimal('reference_price',18,4)->nullable();
            $t->string('currency',3)->nullable();
            $t->date('price_as_of')->nullable();
            $t->unsignedSmallInteger('lead_days')->nullable();
            $t->unique(['rfq_id','product_identity']);
        });
    }
    public function down() {
        Schema::dropIfExists('tygo_rfq_lines');
        Schema::dropIfExists('tygo_rfqs');
        Schema::dropIfExists('tygo_rfq_groups');
    }
};
