<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryMethod extends Model
{
    protected $fillable = ['code', 'name', 'enabled', 'base_fee', 'sort_order'];

    protected $casts = [
        'enabled' => 'bool',
        'base_fee' => 'decimal:2',
        'sort_order' => 'int',
    ];
}