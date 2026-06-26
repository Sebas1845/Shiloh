<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $fillable = [
        'store_location_id',
        'name',
        'capacity',
        'status',
        'is_active',
    ];

    public function storeLocation()
    {
        return $this->belongsTo(StoreLocation::class);
    }
}
