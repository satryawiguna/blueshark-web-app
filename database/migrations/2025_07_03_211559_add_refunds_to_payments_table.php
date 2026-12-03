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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('refunded_by')->after('amount')->nullable();
            $table->string('refunded_at')->after('refunded_by')->nullable();
            $table->string('refund_reason')->after('refunded_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('refunded_by');
            $table->dropColumn('refunded_at');
            $table->dropColumn('refund_reason');
        });
    }
};
