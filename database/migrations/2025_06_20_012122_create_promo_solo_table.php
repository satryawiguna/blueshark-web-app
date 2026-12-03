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
        Schema::create('promo_solo', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id')->unsigned()->index()->nullable(); //user_id

            $table->string('channel_source')->nullable();
            $table->integer('has_marii_cas_rebate')->default(0); // Flag to indicate if the order has a rebate from Marii Cas
            $table->boolean('marii_cas_approved')->default(0);
            $table->decimal('marii_cas_rebate_amount', 10, 2)->nullable(); // Amount of rebate from Marii Cas
            $table->string('colour_ids')->nullable();


            $table->decimal('tax_rate', 10, 2)->default(0.00);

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
        Schema::dropIfExists('promo_solo');
    }
};
