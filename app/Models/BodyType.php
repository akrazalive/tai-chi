<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BodyType extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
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
        return $this->image ? url(config('global.upload_path') . config('global.body_type_image_upload_dir') . $this->image) : '';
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
