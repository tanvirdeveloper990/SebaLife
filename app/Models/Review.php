<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['name', 'image', 'rating', 'text', 'status'];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }
}
