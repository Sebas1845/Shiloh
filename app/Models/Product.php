<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'base_price',
        'is_active',
        'is_featured',
        'track_stock',
        'stock',
        'sort_order',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'track_stock' => 'boolean',
        'stock' => 'integer',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            if (filled($product->slug)) {
                return;
            }

            $baseSlug = Str::slug($product->name) ?: 'producto';
            $slug = $baseSlug;
            $counter = 2;

            while (
                static::query()
                    ->where('slug', $slug)
                    ->when(
                        $product->exists,
                        fn ($query) => $query->whereKeyNot($product->getKey())
                    )
                    ->exists()
            ) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $product->slug = $slug;
        });
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('product_image')
            ->singleFile()
            ->useDisk('public');

        $this
            ->addMediaCollection('product_gallery')
            ->useDisk('public');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function storeLocations(): BelongsToMany
    {
        return $this->belongsToMany(StoreLocation::class, 'product_store_location')
            ->withPivot([
                'is_available',
                'is_featured',
                'price_override',
                'stock',
                'preparation_time_min',
            ])
            ->withTimestamps();
    }
}