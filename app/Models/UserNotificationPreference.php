<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserNotificationPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'new_offers',
        'expiring_offers',
        'membership_reminders',
        'marketing_communications',
    ];

    protected $casts = [
        'new_offers' => 'boolean',
        'expiring_offers' => 'boolean',
        'membership_reminders' => 'boolean',
        'marketing_communications' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
