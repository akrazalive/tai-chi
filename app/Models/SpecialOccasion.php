<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialOccasion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'title_fa',
        'image',
        'status',
        'sort_order',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return get_uploaded_image_url($this->image, 'special_occasion_image_upload_dir');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
