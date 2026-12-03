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
            $table->dropColumn('delivery_address');

            $table->string('delivery_address')->after('total_payable')->nullable();
            $table->string('delivery_state')->after('delivery_address')->nullable();
            $table->string('delivery_postcode')->after('delivery_state')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promo_solo', function (Blueprint $table) {
            $table->dropColumn('delivery_address');
            $table->dropColumn('delivery_state');
            $table->dropColumn('delivery_postcode');
        });
    }
};
