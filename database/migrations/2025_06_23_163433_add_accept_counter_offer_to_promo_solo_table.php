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
        Schema::table('promo_solo', function (Blueprint $table) {
            $table->integer('send_counter_offer')->after('customer_agreement')->default(0);
            $table->integer('accept_counter_offer')->after('send_counter_offer')->default(0);
            $table->double('total_payable')->after('colour_ids')->default(0);

            $table->dropColumn('tax_rate');
            $table->dropColumn('total_wo_tax');
            $table->dropColumn('total_tax');
            $table->dropColumn('total_w_tax');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promo_solo', function (Blueprint $table) {
            $table->dropColumn('send_counter_offer');
            $table->dropColumn('accept_counter_offer');
            $table->dropColumn('total_payable');
        });
    }
};
