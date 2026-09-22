<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            $table->string('title1')->nullable();
            $table->string('title2')->nullable();
            $table->text('description')->nullable();
            $table->string('about_image')->nullable();
            $table->string('badge_title')->nullable();
            $table->string('badge_subtitle')->nullable();
            foreach (range(1, 4) as $i) {
                $table->string("card{$i}_image")->nullable();
                $table->string("card{$i}_count")->nullable();
                $table->string("card{$i}_text")->nullable();
            }
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};
