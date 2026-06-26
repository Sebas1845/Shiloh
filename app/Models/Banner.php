<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'link_url', 'sort_order', 'is_active', 'starts_at', 'ends_at',
    ];

    protected $casts = [
        'is_active' => 'bool',
        'sort_order' => 'int',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];
}