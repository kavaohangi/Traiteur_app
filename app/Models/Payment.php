<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'tranche',
        'amount',
        'method',
        'status',
        'proof',
        'transaction_ref',
        'admin_note',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'tranche' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}
