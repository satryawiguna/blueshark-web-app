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
        Schema::table('order_extensions', function (Blueprint $table) {
            $table->string('mariicas_qr_url')->after('order_id')->nullable();
            $table->string('mariicas_qr_code')->after('mariicas_qr_url')->nullable();
            $table->string('mariicas_qr_name')->after('mariicas_qr_code')->nullable();
            $table->string('mariicas_qr_status')->after('mariicas_qr_name')->nullable();
            $table->string('mariicas_qr_expiry_date')->after('mariicas_qr_status')->nullable();
            $table->string('marii_cas_qr_file')->after('mariicas_qr_expiry_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_extensions', function (Blueprint $table) {
            $table->dropColumn('mariicas_qr_url');
            $table->dropColumn('mariicas_qr_code');
            $table->dropColumn('mariicas_qr_name');
            $table->dropColumn('mariicas_qr_status');
            $table->dropColumn('mariicas_qr_expiry_date');
            $table->dropColumn('marii_cas_qr_file');
        });
    }
};
