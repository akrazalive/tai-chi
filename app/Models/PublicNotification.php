<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicNotification extends Model
{
    protected $fillable = [
        'title',
        'title_fa',
        'description',
        'description_fa',
        'type',
        'company_ids',
        'user_ids',
        'image'
    ];

    protected $casts = [
        'company_ids' => 'array',
        'user_ids' => 'array',
    ];

    public function getImageUrlAttribute()
    {

    
        if ($this->image) {
            return get_uploaded_image_url($this->image, 'public_notification_upload_dir', 'admin_assets/assets/images/users/avatar-1.jpg');
            return asset(config('global.public_notification_upload_dir') . '/' . $this->image);
        }
        return null;
    }
}
