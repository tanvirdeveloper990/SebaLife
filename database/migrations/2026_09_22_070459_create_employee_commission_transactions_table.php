<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The employee's commission ledger.
        Schema::create('employee_commission_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_purchase_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('employee_commission_withdrawal_id')->nullable(); // FK added once that table exists
            $table->string('type', 10); // credit | debit
            $table->decimal('amount', 10, 2);
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_commission_transactions');
    }
};
