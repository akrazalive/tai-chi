<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VoucherRedemptionCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucher_id',
        'user_id',
        'code',
        'order_number',
        'bill_amount',
        'expires_at',
        'is_used'
    ];

    protected $casts = [
        'bill_amount' => 'decimal:2',
        'expires_at' => 'datetime',
        'is_used' => 'boolean'
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
