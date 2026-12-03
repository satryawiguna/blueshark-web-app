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
            $table->string('customer_name')->after('customer_id')->nullable();
            $table->string('customer_phone_no')->after('customer_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promo_solo', function (Blueprint $table) {
            $table->dropColumn('customer_name');
            $table->dropColumn('customer_phone_no');
        });
    }
};
