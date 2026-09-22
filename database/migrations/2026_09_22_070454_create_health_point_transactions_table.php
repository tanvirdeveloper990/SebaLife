<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The customer's Health Point ledger — "Earned Points" (credit) vs "Used Points" (debit/expire).
        Schema::create('health_point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_purchase_id')->nullable()->constrained()->nullOnDelete();
            // No FK constraint: health_point_withdrawals is created by a later migration.
            $table->unsignedBigInteger('health_point_withdrawal_id')->nullable();
            $table->string('type', 10); // credit | debit | expire
            $table->decimal('points', 12, 2);
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_point_transactions');
    }
};
