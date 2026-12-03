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
        Schema::create('order_bike_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');

            $table->string('code')->unique();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('colour')->nullable();

            $table->integer('quantity')->default(1); // Quantity of the item in the order
            $table->decimal('price', 10, 2)->default(0.00); // Price per unit of the item

            $table->string('discount_type')->nullable(); // Type of discount applied (e.g., percentage or fixed amount)
            $table->decimal('discount_value', 10, 2)->default(0.00); // Value of the discount applied
            $table->decimal('total_discount', 10, 2)->default(0.00); // Total discount applied to the accessory
            
            $table->decimal('total_wo_tax', 10, 2)->default(0.00);
            $table->decimal('total_tax', 10, 2)->default(0.00);
            $table->decimal('total_w_tax', 10, 2)->default(0.00);
            $table->decimal('tax_rate', 10, 2)->default(0.00);

            $table->text('remarks')->nullable(); // Optional remarks for the order detail
            
            $table->string('vin_number')->nullable(); // Vehicle Identification Number
            $table->string('plate_number')->nullable(); // Vehicle Plate Number
            $table->timestamp('road_tax_expiry_at')->nullable(); // Road Tax Expiry Date
            $table->timestamp('insurance_expiry_at')->nullable(); // Insurance Expiry Date

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_bike_details');
    }
};
