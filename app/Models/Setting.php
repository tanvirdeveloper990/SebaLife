<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'company_name', 'email', 'phone', 'address', 'mission_banner', 'office_days', 'office_hours', 'google_maps',
        'facebook', 'youtube', 'instagram', 'linkedin', 'whatsapp', 'copyright', 'footer_description',
        'header_logo', 'footer_logo', 'favicon',
        'commission_monthly_percent', 'commission_other_percent',
        'health_point_percent', 'health_point_value', 'health_point_expiry_days', 'health_point_terms',
        'sslcommerz_store_id', 'sslcommerz_store_password', 'sslcommerz_sandbox',
        'payment_badge', 'payment_title', 'payment_subtitle',
        'membership_cta_title', 'membership_cta_subtitle', 'membership_cta_button_text', 'membership_cta_button_link',
        'membership_hero_badge', 'membership_hero_title_prefix', 'membership_hero_title_highlight', 'membership_hero_title_suffix',
        'membership_hero_description', 'membership_hero_image', 'membership_hero_sticker_line1', 'membership_hero_sticker_line2',
        'membership_benefit1_label', 'membership_benefit2_label', 'membership_benefit3_label', 'membership_benefit4_label',
    ];

    public const DEFAULT_FOOTER_DESCRIPTION = 'A healthcare support platform making essential services more accessible, '
        .'affordable and convenient for individuals and families across Bangladesh.';

    public const DEFAULT_HEALTH_POINT_TERMS = 'মাসিক হেলথ প্লানের ক্ষেত্রে টানা ৬ মাস পেমেন্ট করার পর ও ৯০ '
        .'দিনের প্লানের ক্ষেত্রে ১ম রিনিউয়ালের পর থেকে হেলথপয়েন্ট ব্যবহার করা যাবে। অন্য প্লানের জন্য নিয়ম '
        .'অপরিবর্তিত থাকবে। হেলথপয়েন্ট ব্যবহার করতে নিয়মিত পেমেন্ট করুন।';

    public const DEFAULT_PAYMENT_BADGE = 'Secure Payment';

    public const DEFAULT_PAYMENT_TITLE = 'Easy Payment Options Pay Conveniently';

    public const DEFAULT_PAYMENT_SUBTITLE = 'You can complete your Seba Life membership payment through popular and secure payment methods.';

    public const DEFAULT_MEMBERSHIP_CTA_TITLE = 'Protect Your Health With Seba Life';

    public const DEFAULT_MEMBERSHIP_CTA_SUBTITLE = 'Choose your preferred membership plan today and enjoy reliable healthcare support for you and your family.';

    public const DEFAULT_MEMBERSHIP_CTA_BUTTON_TEXT = 'Become a Member';

    public const DEFAULT_MEMBERSHIP_CTA_BUTTON_LINK = '/register';

    public const DEFAULT_MEMBERSHIP_HERO_BADGE = 'Membership Plans';

    public const DEFAULT_MEMBERSHIP_HERO_TITLE_PREFIX = 'Choose Your';

    public const DEFAULT_MEMBERSHIP_HERO_TITLE_HIGHLIGHT = 'Seba Life';

    public const DEFAULT_MEMBERSHIP_HERO_TITLE_SUFFIX = 'Membership Plan';

    public const DEFAULT_MEMBERSHIP_HERO_DESCRIPTION = 'Select a membership package that fits your healthcare needs and enjoy access to '
        .'essential healthcare support services including doctor consultation, blood assistance, hospital cashback, and health point benefits.';

    public const DEFAULT_MEMBERSHIP_HERO_STICKER_LINE1 = 'Healthy Families';

    public const DEFAULT_MEMBERSHIP_HERO_STICKER_LINE2 = 'Happier Tomorrows';

    public const DEFAULT_MEMBERSHIP_BENEFIT1_LABEL = 'Doctor Consultation';

    public const DEFAULT_MEMBERSHIP_BENEFIT2_LABEL = 'Blood Assistance';

    public const DEFAULT_MEMBERSHIP_BENEFIT3_LABEL = 'Hospital Cashback';

    public const DEFAULT_MEMBERSHIP_BENEFIT4_LABEL = 'Health Point';

    protected function casts(): array
    {
        return [
            'commission_monthly_percent' => 'decimal:2', 'commission_other_percent' => 'decimal:2',
            'health_point_percent' => 'decimal:2', 'health_point_value' => 'decimal:2',
            'sslcommerz_sandbox' => 'boolean',
        ];
    }

    protected $appends = ['header_logo_url', 'footer_logo_url', 'favicon_url', 'mission_banner_url', 'membership_hero_image_url'];

    /** Single-row settings table, cached so every request stays fast. */
    public static function current(): self
    {
        return Cache::rememberForever('app_settings', fn () => static::firstOrCreate([]));
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('app_settings'));
    }

    private function url(?string $path): string
    {
        if (! $path) {
            return asset('images/logo.jpg');
        }

        return str_starts_with($path, 'images/') ? asset($path) : asset('storage/'.$path);
    }

    public function getHeaderLogoUrlAttribute(): string
    {
        return $this->url($this->header_logo);
    }

    public function getFooterLogoUrlAttribute(): string
    {
        return $this->url($this->footer_logo);
    }

    /** Hero image of the Mission & Vision page (design default until one is uploaded). */
    public function getMissionBannerUrlAttribute(): string
    {
        return $this->mission_banner ? asset('storage/'.$this->mission_banner) : asset('site/assets/img/about/banner.jpg');
    }

    /** Embed URL for the public maps: the pasted Google Maps link, else a search on the address, else none. */
    public function getMapEmbedUrlAttribute(): ?string
    {
        if ($this->google_maps) {
            return $this->google_maps;
        }

        return $this->address ? 'https://www.google.com/maps?q='.urlencode($this->address).'&output=embed' : null;
    }

    public function getFaviconUrlAttribute(): string
    {
        return $this->url($this->favicon);
    }

    public function getFooterDescriptionAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_FOOTER_DESCRIPTION;
    }

    /** Falls back to a sensible default notice until the admin writes their own. */
    public function getHealthPointTermsAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_HEALTH_POINT_TERMS;
    }

    public function getPaymentBadgeAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_PAYMENT_BADGE;
    }

    public function getPaymentTitleAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_PAYMENT_TITLE;
    }

    public function getPaymentSubtitleAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_PAYMENT_SUBTITLE;
    }

    public function getMembershipCtaTitleAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_CTA_TITLE;
    }

    public function getMembershipCtaSubtitleAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_CTA_SUBTITLE;
    }

    public function getMembershipCtaButtonTextAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_CTA_BUTTON_TEXT;
    }

    public function getMembershipCtaButtonLinkAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_CTA_BUTTON_LINK;
    }

    public function getMembershipHeroBadgeAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_HERO_BADGE;
    }

    public function getMembershipHeroTitlePrefixAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_HERO_TITLE_PREFIX;
    }

    public function getMembershipHeroTitleHighlightAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_HERO_TITLE_HIGHLIGHT;
    }

    public function getMembershipHeroTitleSuffixAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_HERO_TITLE_SUFFIX;
    }

    public function getMembershipHeroDescriptionAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_HERO_DESCRIPTION;
    }

    /** Family photo on the Membership page hero (design default until one is uploaded). */
    public function getMembershipHeroImageUrlAttribute(): string
    {
        return $this->membership_hero_image ? asset('storage/'.$this->membership_hero_image) : asset('site/assets/img/services/3.jpg');
    }

    public function getMembershipHeroStickerLine1Attribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_HERO_STICKER_LINE1;
    }

    public function getMembershipHeroStickerLine2Attribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_HERO_STICKER_LINE2;
    }

    public function getMembershipBenefit1LabelAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_BENEFIT1_LABEL;
    }

    public function getMembershipBenefit2LabelAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_BENEFIT2_LABEL;
    }

    public function getMembershipBenefit3LabelAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_BENEFIT3_LABEL;
    }

    public function getMembershipBenefit4LabelAttribute(?string $value): string
    {
        return $value ?: self::DEFAULT_MEMBERSHIP_BENEFIT4_LABEL;
    }
}