<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorDocument extends Model
{
    protected $fillable = [
        'vendor_detail_id',
        'title',
        'file_path'
    ];

    protected $appends = ['file_url'];

    public function getFileUrlAttribute()
    {
        return get_uploaded_image_url($this->file_path, 'vendor_docs_upload_dir');
    }

    public function vendorDetail()
    {
        return $this->belongsTo(VendorDetail::class)->withTrashed();
    }
}
