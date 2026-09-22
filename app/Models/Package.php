<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = ['name', 'tagline', 'description', 'theme', 'features', 'prices', 'status', 'sort_order'];

    protected function casts(): array
    {
        return ['features' => 'array', 'prices' => 'array', 'status' => 'boolean'];
    }
}
