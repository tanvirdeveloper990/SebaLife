<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePoint extends Model
{
    protected $fillable = ['service_id', 'text', 'sort_order'];
}
