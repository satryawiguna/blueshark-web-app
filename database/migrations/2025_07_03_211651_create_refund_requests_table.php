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
        Schema::create('refund_requests', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->integer('status')->default(0);
            $table->string('model_ids');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_phone_no');
            $table->decimal('refund_amount_wo_tax', 10, 2);
            $table->decimal('refund_tax_amount', 10, 2);
            $table->decimal('refund_amount_w_tax', 10, 2);
            $table->text('remarks')->nullable();
            $table->string('pay_server_refund_id')->nullable();
            $table->string('pay_server_refund_status')->nullable();
            $table->string('pay_server_refund_trans_reference')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refund_requests');
    }
};
