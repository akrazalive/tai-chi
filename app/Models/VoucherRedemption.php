<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class VoucherRedemption extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'voucher_id',
        'user_id',
        'vendor_user_id',
        'voucher_title',
        'offer_type',
        'discount_value',
        'per_piece_price',
        'qr_code_string',
        'order_number',
        'bill_amount',
        'amount_saved',
        'redeemed_at'
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'per_piece_price' => 'decimal:2',
        'bill_amount' => 'decimal:2',
        'amount_saved' => 'decimal:2',
        'redeemed_at' => 'datetime'
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function vendorUser()
    {
        return $this->belongsTo(User::class, 'vendor_user_id')->withTrashed();
    }
}
