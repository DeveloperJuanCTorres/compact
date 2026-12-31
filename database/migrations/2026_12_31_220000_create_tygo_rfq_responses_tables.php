<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tygo_rfq_responses',function(Blueprint $t){
            $t->id();
            $t->foreignId('rfq_id')->constrained('tygo_rfqs')->restrictOnDelete();
            $t->unsignedInteger('revision');
            $t->uuid('request_key')->unique();
            $t->unsignedTinyInteger('current_slot')->nullable();
            $t->date('received_on');
            $t->date('valid_until');
            $t->string('currency',3);
            $t->string('external_reference',120)->nullable();
            $t->string('payment_terms',255);
            $t->string('channel',30);
            $t->text('notes')->nullable();
            $t->unsignedBigInteger('recorded_by');
            $t->timestamps();
            $t->unique(['rfq_id','revision'],'tygo_rfq_response_revision');
            $t->unique(['rfq_id','current_slot'],'tygo_rfq_response_current');
        });
        Schema::create('tygo_rfq_response_lines',function(Blueprint $t){
            $t->id();
            $t->foreignId('response_id')->constrained('tygo_rfq_responses')->restrictOnDelete();
            $t->foreignId('rfq_line_id')->constrained('tygo_rfq_lines')->restrictOnDelete();
            $t->unsignedBigInteger('offered_qty');
            $t->boolean('independent_terms')->default(false);
            $t->decimal('unit_price',16,4)->nullable();
            $t->string('tax_mode',12)->nullable();
            $t->decimal('tax_rate',5,2)->nullable();
            $t->decimal('net',18,2)->nullable();
            $t->decimal('tax',18,2)->nullable();
            $t->decimal('extra_cost',18,2)->nullable();
            $t->decimal('total',18,2)->nullable();
            $t->unsignedSmallInteger('lead_days')->nullable();
            $t->string('notes',500)->nullable();
            $t->unique(['response_id','rfq_line_id'],'tygo_rfq_response_line');
        });
        Schema::create('tygo_rfq_awards',function(Blueprint $t){
            $t->id();
            $t->foreignId('rfq_id')->constrained('tygo_rfqs')->restrictOnDelete();
            $t->foreignId('response_line_id')->constrained('tygo_rfq_response_lines')->restrictOnDelete();
            $t->char('product_identity',64);
            $t->char('active_key',64)->nullable()->unique();
            $t->unsignedBigInteger('approval_batch_id');
            $t->dateTime('approval_cutoff');
            $t->decimal('approval_stock',24,8);
            $t->decimal('approval_minimum',24,8);
            $t->decimal('approval_suggested',24,8);
            $t->boolean('stale_ack')->default(false);
            $t->unsignedBigInteger('approved_by');
            $t->string('reason',500);
            $t->string('status',20)->default('aprobada');
            $t->unsignedBigInteger('closed_by')->nullable();
            $t->dateTime('closed_at')->nullable();
            $t->string('close_reason',500)->nullable();
            $t->timestamps();
            $t->index(['rfq_id','status']);
        });
    }
    public function down() {
        Schema::dropIfExists('tygo_rfq_awards');
        Schema::dropIfExists('tygo_rfq_response_lines');
        Schema::dropIfExists('tygo_rfq_responses');
    }
};
