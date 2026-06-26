<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRegistrationFlow extends Model
{
    protected $fillable = [
        'email',
        'email_verified_at',
        'name',
        'document_type',
        'document_number',
        'phone',
        'phone_verified_at',
        'phone_verification_channel',
        'address_data',
        'password',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'expires_at' => 'datetime',
        'address_data' => 'array',
    ];
}