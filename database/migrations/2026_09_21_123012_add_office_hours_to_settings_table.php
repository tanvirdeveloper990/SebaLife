<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('office_days')->nullable()->after('address');   // e.g. Saturday – Thursday
            $table->string('office_hours')->nullable()->after('office_days'); // e.g. 9AM – 6PM
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['office_days', 'office_hours']);
        });
    }
};
