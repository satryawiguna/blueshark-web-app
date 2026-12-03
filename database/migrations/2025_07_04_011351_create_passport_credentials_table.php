<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('passport_credentials')) {
            Schema::create('passport_credentials', function (Blueprint $table) {
                $table->id();

                $table->string('config_name')->nullable();
                $table->string('code')->unique();
                $table->string('name');
                $table->text('access_token');
                $table->dateTime('expires_at')->nullable();

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('passport_credentials');
    }
};
