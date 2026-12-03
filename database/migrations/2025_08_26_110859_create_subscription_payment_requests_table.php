<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscription_payment_requests', function (Blueprint $table) {
            $table->id();
            $table->integer('subscribe_id');
            $table->string('subscribe_code');
            $table->string('bill_code');
            $table->integer('user_id');
            $table->string('phone_no');
            $table->decimal('amount', 10, 2);
            $table->string('status')->default(0);
            $table->text('remarks')->nullable();
            $table->integer('bill_cycle_no');
            $table->string('fpx_payment_status')->nullable();
            $table->string('fpx_payment_reference')->nullable();
            $table->json('fpx_response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_payment_requests');
    }
};
