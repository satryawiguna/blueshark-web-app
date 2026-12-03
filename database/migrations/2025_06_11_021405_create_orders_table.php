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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id')->unsigned()->index()->nullable(); //user_id
            $table->integer('salesperson_id')->unsigned()->index()->nullable(); //user_id
            $table->string('order_number')->unique(); //BOOKING-1

            $table->integer('has_marii_cas_rebate')->default(0); // Flag to indicate if the order has a rebate from Marii Cas
            $table->decimal('marii_cas_rebate_amount', 10, 2)->default(0.00); // Amount of rebate from Marii Cas

            $table->string('discount_type')->nullable(); // Type of discount applied (e.g., percentage or fixed amount)
            $table->decimal('discount_value', 10, 2)->default(0.00); // Value of the discount applied
            $table->decimal('total_discount', 10, 2)->default(0.00); // Total discount applied to the accessory

            $table->decimal('tax_rate', 10, 2)->default(0.00);

            $table->string('surcharge_label')->nullable(); // Type of surcharge applied (e.g., percentage or fixed amount)
            $table->string('surcharge_type')->nullable(); // Type of surcharge applied (e.g., percentage or fixed amount)
            $table->decimal('surcharge_value', 10, 2)->default(0.00); // Value of the surcharge applied
            $table->decimal('surcharge_amount_wo_tax', 10, 2)->default(0.00); // Total surcharge applied to the accessory
            $table->decimal('surcharge_amount_w_tax', 10, 2)->default(0.00); // Subtotal of the order before tax

            $table->decimal('total_wo_tax', 10, 2)->default(0.00);
            $table->decimal('total_tax', 10, 2)->default(0.00);
            $table->decimal('total_w_tax', 10, 2)->default(0.00);

            $table->string('status')->default(0);
            $table->text('remarks')->nullable();

            $table->string('cancelled_by')->nullable(); // User who cancelled the order
            $table->text('cancelled_reason')->nullable(); // Reason for cancellation
            $table->timestamp('cancelled_at')->nullable(); // Timestamp when the order was cancelled

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
