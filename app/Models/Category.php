<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'image',
        'icon',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $appends = ['image_url', 'icon_url'];

    public function getImageUrlAttribute()
    {
        return get_uploaded_image_url($this->image, 'category_image_upload_dir');
    }

    public function getIconUrlAttribute()
    {
        return get_uploaded_image_url($this->icon, 'category_image_upload_dir');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function vendors()
    {
        return $this->belongsToMany(VendorDetail::class, 'vendor_categories', 'category_id', 'vendor_detail_id')->withTimestamps();
    }

    public function membershipPlans()
    {
        return $this->belongsToMany(MembershipPlan::class, 'membership_plan_categories', 'category_id', 'membership_plan_id')->withTimestamps();
    }

    public function vouchers()
    {
        return $this->belongsToMany(Voucher::class, 'voucher_categories', 'category_id', 'voucher_id')->withTimestamps();
    }
}
