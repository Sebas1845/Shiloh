<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreLocationPolicy extends Model
{
    protected $fillable = [
        'store_location_id',
        'allow_delivery',
        'allow_pickup',
        'allow_dine_in',
        'base_delivery_fee',
        'free_delivery_min_total',
        'min_order_amount',
        'max_distance_km',
        'estimated_delivery_time_min',
        'estimated_delivery_time_max',
        'is_active',
    ];

    protected $casts = [
        'allow_delivery' => 'boolean',
        'allow_pickup' => 'boolean',
        'allow_dine_in' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function storeLocation()
    {
        return $this->belongsTo(StoreLocation::class);
    }
}
