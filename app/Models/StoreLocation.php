<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class StoreLocation extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'slug',
        'city',
        'state',
        'country_code',
        'address',
        'latitude',
        'longitude',
        'phone',
        'email',
        'manager_name',
        'manager_phone',
        'description',
        'opens_at',
        'closes_at',
        'is_main',
        'is_active',

        'delivery_enabled',
        'delivery_free_radius_km',
        'delivery_max_radius_km',
        'delivery_extra_km_price',
        'delivery_base_price',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_main' => 'boolean',
        'is_active' => 'boolean',
        'delivery_enabled' => 'boolean',
        'delivery_free_radius_km' => 'float',
        'delivery_max_radius_km' => 'float',
        'delivery_extra_km_price' => 'float',
        'delivery_base_price' => 'float',
        'opens_at' => 'datetime:H:i',
        'closes_at' => 'datetime:H:i',
    ];

    protected static function booted(): void
    {
        static::saving(function (StoreLocation $storeLocation) {
            if (blank($storeLocation->slug)) {
                $baseSlug = Str::slug($storeLocation->name);

                $storeLocation->slug = $baseSlug ?: 'local-' . uniqid();
            }
        });
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['is_primary', 'is_manager', 'is_active'])
            ->withTimestamps();
    }

    public function policies()
    {
        return $this->hasOne(StoreLocationPolicy::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}