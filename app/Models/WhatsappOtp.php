<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappOtp extends Model
{
    protected $fillable = [
        'phone',
        'otp_hash',
        'attempts',
        'expires_at',
        'last_sent_at',
        'verification_token_hash',
        'verified_until',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'last_sent_at' => 'datetime',
            'verified_until' => 'datetime',
        ];
    }
}
