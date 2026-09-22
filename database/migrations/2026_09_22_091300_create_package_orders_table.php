<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A pending SSLCommerz checkout. Turns into a real PackagePurchase (commission +
        // health points) once the payment is validated — see CheckoutController.
        Schema::create('package_orders', function (Blueprint $table) {
            $table->id();
            $table->string('tran_id')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained();
            $table->string('membership_type', 20);
            $table->unsignedSmallInteger('duration_months');
            $table->string('duration_label')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('status', 20)->default('pending'); // pending | paid | failed | cancelled
            $table->string('val_id')->nullable();
            $table->string('payment_method')->nullable();
            $table->foreignId('package_purchase_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_orders');
    }
};
