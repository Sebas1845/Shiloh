<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryZone extends Model
{
    protected $fillable = [
        'store_location_id',
        'name',
        'slug',
        'city',
        'state',
        'country_code',
        'is_active',
        'has_coverage',
        'base_fee',
        'free_delivery_min_total',
        'max_distance_km',
        'estimated_time_min',
        'estimated_time_max',
        'sort_order',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'has_coverage' => 'boolean',
        'base_fee' => 'decimal:2',
        'free_delivery_min_total' => 'decimal:2',
        'max_distance_km' => 'decimal:2',
    ];

    public function storeLocation(): BelongsTo
    {
        return $this->belongsTo(StoreLocation::class);
    }

    public function neighborhoods(): HasMany
    {
        return $this->hasMany(DeliveryZoneNeighborhood::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(DeliveryZoneSchedule::class);
    }
}