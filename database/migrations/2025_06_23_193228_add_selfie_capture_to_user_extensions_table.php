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
        Schema::table('user_extensions', function (Blueprint $table) {
            $table->string('selfie_capture')->after('marii_cas_qr_file')->nullable();
            $table->string('delivery_address')->after('selfie_capture')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_extensions', function (Blueprint $table) {
            $table->dropColumn('selfie_capture');
            $table->dropColumn('delivery_address');
        });
    }
};
