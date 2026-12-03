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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->unsigned()->index(); // ID of the user making the withdrawal
            $table->integer('customer_id')->unsigned()->index(); // ID of the customer associated with the withdrawal
            $table->string('bank_name');
            $table->string('bank_account_number');
            $table->decimal('amount', 10, 2)->default(0.00); // Amount to be withdrawn
            $table->string('withdrawal_reference')->nullable(); // Reference for the withdrawal
            $table->text('remarks')->nullable(); // Additional notes about the withdrawal
            $table->integer('status')->default(0); // Indicates if the withdrawal has been processed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
