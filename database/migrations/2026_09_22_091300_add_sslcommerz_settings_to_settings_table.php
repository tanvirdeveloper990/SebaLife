<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('sslcommerz_store_id')->nullable();
            $table->string('sslcommerz_store_password')->nullable();
            $table->boolean('sslcommerz_sandbox')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['sslcommerz_store_id', 'sslcommerz_store_password', 'sslcommerz_sandbox']);
        });
    }
};
