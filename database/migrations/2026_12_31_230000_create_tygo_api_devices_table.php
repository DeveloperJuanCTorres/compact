<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tygo_api_devices', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('name', 120);
            $t->char('token_hash', 64)->unique();
            $t->json('scopes');
            $t->boolean('active')->default(true);
            $t->boolean('alerts_enabled')->default(false);
            $t->unsignedBigInteger('alerts_from_order_id')->default(0);
            $t->dateTime('expires_at'); // UTC
            $t->timestamps();
        });
        Schema::create('tygo_api_order_deliveries', function (Blueprint $t) {
            $t->uuid('device_id');
            $t->unsignedBigInteger('order_id');
            $t->dateTime('acknowledged_at'); // UTC
            $t->primary(['device_id','order_id']);
            $t->foreign('device_id')->references('id')->on('tygo_api_devices')->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tygo_api_order_deliveries');
        Schema::dropIfExists('tygo_api_devices');
    }
};
