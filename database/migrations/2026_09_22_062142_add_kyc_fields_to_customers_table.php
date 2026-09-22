<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->date('date_of_birth')->nullable()->after('last_name');
            $table->unsignedTinyInteger('age')->nullable()->after('date_of_birth');
            $table->string('id_type', 20)->nullable()->after('age'); // nid | passport | driving_license
            $table->string('id_number')->nullable()->after('id_type');
            $table->string('gender', 10)->nullable()->after('id_number'); // male | female
            $table->string('district')->nullable()->after('gender');
            $table->string('thana')->nullable()->after('district');
            $table->text('customer_address')->nullable()->after('thana');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'date_of_birth', 'age', 'id_type', 'id_number', 'gender', 'district', 'thana', 'customer_address']);
        });
    }
};
