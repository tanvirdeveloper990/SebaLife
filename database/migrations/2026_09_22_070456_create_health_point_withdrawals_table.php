<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_point_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->decimal('requested_points', 12, 2);
            $table->decimal('approved_points', 12, 2)->nullable(); // admin can pay less or more than requested
            $table->string('wallet_number'); // bKash number the payment goes to (defaults to the customer's phone)
            $table->json('bill_files')->nullable(); // up to 2 uploaded bill-copy images
            $table->string('status', 20)->default('pending'); // pending | approved | rejected | paid
            $table->text('admin_note')->nullable();
            $table->string('proof_file')->nullable(); // admin's payment proof, required to mark as paid
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_point_withdrawals');
    }
};
