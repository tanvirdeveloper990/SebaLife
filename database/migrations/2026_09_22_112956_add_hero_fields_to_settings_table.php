<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            // Membership page top banner ("Choose Your Seba Life Membership Plan").
            $table->string('membership_hero_badge')->nullable();
            $table->string('membership_hero_title_prefix')->nullable();
            $table->string('membership_hero_title_highlight')->nullable();
            $table->string('membership_hero_title_suffix')->nullable();
            $table->text('membership_hero_description')->nullable();
            $table->string('membership_hero_image')->nullable();
            $table->string('membership_hero_sticker_line1')->nullable();
            $table->string('membership_hero_sticker_line2')->nullable();
            $table->string('membership_benefit1_label')->nullable();
            $table->string('membership_benefit2_label')->nullable();
            $table->string('membership_benefit3_label')->nullable();
            $table->string('membership_benefit4_label')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'membership_hero_badge', 'membership_hero_title_prefix', 'membership_hero_title_highlight',
                'membership_hero_title_suffix', 'membership_hero_description', 'membership_hero_image',
                'membership_hero_sticker_line1', 'membership_hero_sticker_line2',
                'membership_benefit1_label', 'membership_benefit2_label', 'membership_benefit3_label', 'membership_benefit4_label',
            ]);
        });
    }
};
