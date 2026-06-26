<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'is_active',
        'delivery_enabled',
        'delivery_free_radius_km',
        'delivery_max_radius_km',
        'delivery_extra_km_price',
        'delivery_base_price',
        'opens_at',
        'closes_at',
    ];
    protected $casts = [
        'is_active' => 'bool',
        'delivery_enabled' => 'bool',
        'delivery_free_radius_km' => 'float',
        'delivery_max_radius_km' => 'float',
        'delivery_extra_km_price' => 'float',
        'delivery_base_price' => 'float',
    ];
    
}
