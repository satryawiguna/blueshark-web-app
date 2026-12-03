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
            $table->string('marii_cas_qr_file')->after('marii_cas_qr')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_extensions', function (Blueprint $table) {
            $table->dropColumn('marii_cas_qr_file');
        });
    }
};
