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
        Schema::create('bills', function (Blueprint $table) {
            $table->id(); // bigint unsigned auto incrementsc
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('frequency')->default('MONTH'); 
            $table->integer('interval')->default(1);
            $table->integer('day_count_to_start')->default(0);
            $table->integer('status')->default(0);
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->boolean('is_grandfathered')->default(false);
            
            // JSON column with constraint
            $table->json('day_count_to_notify_before_due_date')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // indexes
            $table->index('status', 'bills_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
