<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete(); // snapshot of the customer's reference

            $table->string('membership_type', 20); // single | joint | family
            $table->unsignedSmallInteger('duration_months'); // 1 | 3 | 6 | 12
            $table->string('duration_label')->nullable(); // "6 Months", as shown on the pricing table
            $table->decimal('amount', 10, 2); // price paid

            // Commission snapshot (percent at the time of purchase, so later Settings changes never rewrite history).
            $table->decimal('commission_percent', 5, 2)->default(0);
            $table->decimal('commission_amount', 10, 2)->default(0);

            // Health point snapshot
            $table->decimal('health_point_percent', 5, 2)->default(0);
            $table->decimal('health_point_value', 8, 2)->default(1);
            $table->decimal('health_points_total', 12, 2)->default(0);
            $table->decimal('health_points_monthly', 12, 2)->default(0);
            $table->decimal('health_points_used', 12, 2)->default(0);
            $table->decimal('health_points_expired', 12, 2)->default(0);
            $table->date('duration_ends_at')->nullable();
            $table->date('points_expire_at')->nullable();

            $table->timestamp('purchased_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_purchases');
    }
};
