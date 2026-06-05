<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoucherFavorite extends Model
{
    protected $fillable = ['user_id', 'voucher_id'];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class)->withTrashed();
    }
}
