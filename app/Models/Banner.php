<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['banner_image', 'status'];

    protected $appends = ['banner_image_url'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function getBannerImageUrlAttribute(): string
    {
        return asset('storage/'.$this->banner_image);
    }
}
