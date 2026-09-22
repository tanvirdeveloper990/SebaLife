<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['name', 'logo', 'color', 'status'];

    protected $appends = ['logo_url'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }
}
