<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MembershipPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'price',
        'trial_days',
        'no_of_days',
        'icon_image',
        'discount_badge_text',
        'monthly_price',
        'offer_end_date',
        'is_newcomer_gift',
        'gift_banner_text',
        'stripe_product_id',
        'stripe_price_id',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $appends = ['icon_image_url'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'membership_plan_categories', 'membership_plan_id', 'category_id');
    }

    public function getIconImageUrlAttribute()
    {
        return get_uploaded_image_url($this->icon_image, 'plan_icon_upload_dir');
    }
}
