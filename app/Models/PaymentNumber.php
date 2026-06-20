<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentNumber extends Model
{
    protected $fillable = [
        'provider',
        'number',
        'holder_name',
        'instructions',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
