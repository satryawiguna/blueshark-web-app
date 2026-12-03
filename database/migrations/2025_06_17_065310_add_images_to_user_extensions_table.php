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
            $table->string('front_nric_image')->after('driving_license')->nullable();
            $table->string('back_nric_image')->after('front_nric_image')->nullable();
            $table->string('driving_license_image')->after('back_nric_image')->nullable();
            $table->string('marii_cas_qr')->after('driving_license_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_extensions', function (Blueprint $table) {
            $table->dropIfExists('front_nric_image');
            $table->dropIfExists('back_nric_image');
            $table->dropIfExists('driving_license_image');
            $table->dropIfExists('marii_cas_qr');
        });
    }
};
