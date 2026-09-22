<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per month of a purchase; a due row is credited (turned into a
        // health_point_transactions "credit" row) by HealthPointService::processDue().
        Schema::create('health_point_credit_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_purchase_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('month_index'); // 1..N
            $table->date('scheduled_date');
            $table->decimal('points', 12, 2);
            $table->boolean('credited')->default(false);
            $table->timestamp('credited_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_point_credit_schedules');
    }
};
