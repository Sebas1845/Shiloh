<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerAddress extends Model
{
    protected $fillable = [
        'customer_id',
        'delivery_zone_id',
        'label',
        'recipient_name',
        'phone',
        'city',
        'state',
        'country_code',
        'zone_type',
        'zone_name',
        'zone_slug',
        'address_line',
        'formatted_address',
        'mapbox_place_id',
        'property_type',
        'block',
        'tower',
        'floor',
        'apartment',
        'reference',
        'latitude',
        'longitude',
        'source',
        'coverage_status',
        'delivery_fee',
        'estimated_time_min',
        'estimated_time_max',
        'distance_km',
        'is_default',
        'is_active',
        'validated_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'delivery_fee' => 'decimal:2',
        'distance_km' => 'decimal:3',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'validated_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }
}