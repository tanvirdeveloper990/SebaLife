<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_vision_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_vision_id')->constrained()->cascadeOnDelete();
            $table->string('icon')->nullable();
            $table->string('color', 20)->default('#1565c0');
            $table->string('title');
            $table->text('text')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_vision_items');
    }
};
