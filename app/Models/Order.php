<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'store_location_id',
        'customer_id',
        'customer_address_id',
        'created_by_user_id',
        'status',
        'payment_status',
        'total',
    ];

    public function storeLocation()
    {
        return $this->belongsTo(StoreLocation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
