<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    public const IMAGES = ['card_image', 'overview_image', 'why_image'];

    protected $guarded = [];

    protected $appends = ['card_image_url', 'overview_image_url', 'why_image_url'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function features(): HasMany
    {
        return $this->hasMany(ServiceFeature::class)->orderBy('sort_order');
    }

    public function points(): HasMany
    {
        return $this->hasMany(ServicePoint::class)->orderBy('sort_order');
    }

    private function url(?string $path): ?string
    {
        return $path ? asset('storage/'.$path) : null;
    }

    public function getCardImageUrlAttribute(): ?string
    {
        return $this->url($this->card_image);
    }

    public function getOverviewImageUrlAttribute(): ?string
    {
        return $this->url($this->overview_image);
    }

    public function getWhyImageUrlAttribute(): ?string
    {
        return $this->url($this->why_image);
    }
}
