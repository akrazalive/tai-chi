<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Banner extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'subtitle',
        'tagline',
        'image',
        'link_type',
        'voucher_id',
        'vendor_detail_id',
        'external_url',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return get_uploaded_image_url($this->image, 'banner_image_upload_dir', 'admin_assets/assets/images/no-image.png');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function vendorDetail()
    {
        return $this->belongsTo(VendorDetail::class);
    }
}
