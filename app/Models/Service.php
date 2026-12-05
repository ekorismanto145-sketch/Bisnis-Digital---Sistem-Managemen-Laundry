<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price_per_kg',
        'unit',
        'estimated_duration',
        'is_active',
    ];
}
