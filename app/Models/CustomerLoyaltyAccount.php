<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerLoyaltyAccount extends Model
{
    protected $fillable = [
        'customer_id',
        'loyalty_code',
        'points_balance',
        'completed_orders_count',
        'completed_orders_amount',
        'tier',
        'last_reward_at',
    ];

    protected $casts = [
        'completed_orders_amount' => 'decimal:2',
        'last_reward_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }
}