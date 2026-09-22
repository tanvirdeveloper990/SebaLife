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
            // "Easy Payment Options" section header, shown above the payment method logos on the Membership page.
            $table->string('payment_badge')->nullable();
            $table->string('payment_title')->nullable();
            $table->text('payment_subtitle')->nullable();

            // "Protect Your Health With Seba Life" closing CTA on the Membership page.
            $table->string('membership_cta_title')->nullable();
            $table->text('membership_cta_subtitle')->nullable();
            $table->string('membership_cta_button_text')->nullable();
            $table->string('membership_cta_button_link')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'payment_badge', 'payment_title', 'payment_subtitle',
                'membership_cta_title', 'membership_cta_subtitle', 'membership_cta_button_text', 'membership_cta_button_link',
            ]);
        });
    }
};
