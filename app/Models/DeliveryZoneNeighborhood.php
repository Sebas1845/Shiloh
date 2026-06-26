<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryZoneNeighborhood extends Model
{
    protected $fillable = [
        'delivery_zone_id',
        'zone_type',
        'name',
        'slug',
        'is_active',
        'has_coverage',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'has_coverage' => 'boolean',
    ];

    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }
}