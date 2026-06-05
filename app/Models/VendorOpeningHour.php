<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorOpeningHour extends Model
{
    protected $fillable = [
        'vendor_detail_id',
        'user_id',
        'day',
        'start_time',
        'end_time',
        'is_closed'
    ];

    protected $casts = [
        'is_closed' => 'boolean',
    ];

    public function vendorDetail()
    {
        return $this->belongsTo(VendorDetail::class)->withTrashed();
    }
}
