<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestCheckout extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'document_type',
        'document_number',
        'verified_at',
        'verification_channel',
        'notes',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];
}