<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceFeature extends Model
{
    protected $fillable = ['service_id', 'icon', 'color', 'title', 'text', 'sort_order'];

    protected $appends = ['icon_url'];

    public function getIconUrlAttribute(): ?string
    {
        return $this->icon ? asset('storage/'.$this->icon) : null;
    }
}
