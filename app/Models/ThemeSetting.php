<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ThemeSetting extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'brand_name', 'slogan',
        'primary_color', 'secondary_color', 'background_color',
        'gradient_enabled', 'gradient_from', 'gradient_to', 'gradient_direction',
        'shape_style',
    ];

    protected $casts = [
        'gradient_enabled' => 'bool',
    ];

    // media collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
        $this->addMediaCollection('favicon')->singleFile();
        $this->addMediaCollection('home_background')->singleFile();
    }
}