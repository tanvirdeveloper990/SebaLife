<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            // Listing card
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('card_image')->nullable();
            // Hero banner
            $table->string('hero_title')->nullable();
            $table->text('hero_text')->nullable();
            $table->string('button_text')->nullable();
            // Service overview
            $table->string('overview_title')->nullable();
            $table->text('overview_description')->nullable();
            $table->string('overview_image')->nullable();
            // Key features heading
            $table->string('features_title')->nullable();
            // Why choose
            $table->string('why_title')->nullable();
            $table->string('why_image')->nullable();

            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
