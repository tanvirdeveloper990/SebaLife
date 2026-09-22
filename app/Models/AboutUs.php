<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AboutUs extends Model
{
    protected $table = 'about_us';

    public const IMAGES = ['about_image', 'card1_image', 'card2_image', 'card3_image', 'card4_image'];

    public const TEXTS = [
        'title1', 'title2', 'description', 'badge_title', 'badge_subtitle',
        'card1_count', 'card1_text', 'card2_count', 'card2_text',
        'card3_count', 'card3_text', 'card4_count', 'card4_text',
    ];

    protected $guarded = [];

    protected $appends = ['image_urls'];

    public function getImageUrlsAttribute(): array
    {
        return collect(self::IMAGES)
            ->mapWithKeys(fn ($f) => [$f => $this->$f ? asset('storage/'.$this->$f) : null])
            ->all();
    }

    public static function current(): self
    {
        return static::firstOrCreate([]);
    }

    public function deleteImage(string $field): void
    {
        if ($this->$field) {
            Storage::disk('public')->delete($this->$field);
        }
    }
}
