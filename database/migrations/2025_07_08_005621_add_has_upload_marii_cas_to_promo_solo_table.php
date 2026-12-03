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
            $table->boolean('has_upload_marii_cas')->after('has_marii_cas_rebate')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promo_solo', function (Blueprint $table) {
            $table->dropColumn('has_upload_marii_cas');
        });
    }
};
