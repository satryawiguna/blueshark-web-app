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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->integer('payment_request_id')->unsigned()->index();
            $table->integer('order_id')->unsigned()->index();
            $table->integer('payment_mode_id');
            $table->integer('deposit_id')->nullable();
            $table->string('payment_reference')->nullable();
            $table->string('external_reference')->nullable();
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
