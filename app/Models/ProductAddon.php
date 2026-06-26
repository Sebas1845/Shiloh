<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductAddon extends Model
{
    protected $fillable = [
        'name',
        'code',
        'price',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_addon_product')
            ->withPivot(['max_qty', 'is_required', 'sort_order'])
            ->withTimestamps();
    }
}