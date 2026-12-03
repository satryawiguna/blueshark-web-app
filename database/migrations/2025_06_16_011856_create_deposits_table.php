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
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->integer('payment_request_id')->unsigned()->index();
            $table->integer('order_id')->unsigned()->index();
            $table->string('payment_mode_id')->nullable();
            $table->string('payment_reference')->nullable();
            $table->string('external_reference')->nullable();
            $table->text('remarks')->nullable();
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->integer('applied_to_payment_id')->unsigned()->index();
            $table->integer('status')->default(0); // 0 : Float, 1 : Applied, 2 : Returned
            $table->integer('withdrawal_id')->unsigned()->nullable(); // ID of the withdrawal request associated with the deposit
            $table->integer('returned_by_user_id')->unsigned()->nullable();
            $table->integer('returned_to_customer_id')->unsigned()->nullable();
            $table->timestamp('returned_at')->nullable(); // Timestamp for when the deposit was returned
            $table->string('returned_remarks')->nullable(); // Additional notes about the deposit
            $table->string('returned_bank_name')->default('pending'); // Status of the deposit (e.g., pending, completed, refunded)
            $table->string('returned_bank_account_number')->default('pending'); // Status of the deposit (e.g., pending, completed, refunded)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
