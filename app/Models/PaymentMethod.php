<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['code', 'name', 'enabled', 'instructions', 'sort_order'];

    protected $casts = [
        'enabled' => 'bool',
        'sort_order' => 'int',
    ];
}