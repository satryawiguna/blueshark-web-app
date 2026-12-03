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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('enrollment_id');
            $table->integer('enrollment_status');

            $table->unsignedBigInteger('bill_id');
            $table->string('bill_code');
            $table->string('bill_name');
            $table->text('bill_description');
            $table->decimal('bill_amount', 10, 2);
            $table->string('bill_frequency');
            $table->string('bill_interval');
            $table->timestamp('bill_start_at');

            $table->timestamp('expired_at')->nullable();

            $table->integer('status')->default(1);
            $table->integer('current_bill_cycle')->default(0);

            $table->string('redirect_url')->nullable();
            $table->string('notify_url')->nullable();
            $table->string('fpx_trans_ref')->nullable();
            $table->timestamp('notify_received_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
