<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            // Employee commission: % of a package purchase paid to the referring employee.
            $table->decimal('commission_monthly_percent', 5, 2)->default(10); // 1-month packages
            $table->decimal('commission_other_percent', 5, 2)->default(20);   // 3/6/12-month packages

            // Customer health points: a slice of the purchase price, spread across the
            // package's months and credited as points instead of cash.
            $table->decimal('health_point_percent', 5, 2)->default(25);  // % of price converted to points
            $table->decimal('health_point_value', 8, 2)->default(1);     // taka per 1 point
            $table->unsignedSmallInteger('health_point_expiry_days')->default(7); // grace period after the package ends
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['commission_monthly_percent', 'commission_other_percent', 'health_point_percent', 'health_point_value', 'health_point_expiry_days']);
        });
    }
};
