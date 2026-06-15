<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;

    protected $table = 'settings';

    protected $fillable = [
        'site_name',
        'site_email',
        'support_email',
        'contact_number',
        'address',
        'operating_hours',
        'facebook_link',
        'instagram_link',
        'linkedin_link',
        'twitter_link',
        'app_store_link',
        'play_store_link',
        'logo',
        'favicon',
        'plan_upgrade_discount_percentage',
        'stripe_price_update_strategy',
    ];
}
