<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoyaltyTransaction extends Model
{
    protected $fillable = [
        'customer_loyalty_account_id',
        'customer_id',
        'order_id',
        'type',
        'points',
        'balance_before',
        'balance_after',
        'description',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function loyaltyAccount(): BelongsTo
    {
        return $this->belongsTo(CustomerLoyaltyAccount::class, 'customer_loyalty_account_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}