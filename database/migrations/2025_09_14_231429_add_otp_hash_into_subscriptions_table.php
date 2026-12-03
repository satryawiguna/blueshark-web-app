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
        //checlk if column otp_hash not exists
        if (!Schema::hasColumn('subscriptions', 'otp_hash')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->string('otp_hash')->nullable()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('otp_hash');
        });
    }
};
