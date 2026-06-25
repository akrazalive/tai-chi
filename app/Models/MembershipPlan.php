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
        'title_fa',
        'subtitle',
        'subtitle_fa',
        'description',
        'description_fa',
        'price',
        'price_fa',
        'trial_days',
        'trial_days_fa',
        'no_of_days',
        'no_of_days_fa',
        'icon_image',
        'discount_badge_text',
        'discount_badge_text_fa',
        'monthly_price',
        'monthly_price_fa',
        'offer_end_date',
        'is_newcomer_gift',
        'gift_banner_text',
        'gift_banner_text_fa',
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
