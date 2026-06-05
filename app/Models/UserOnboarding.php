<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserOnboarding extends Model
{
    protected $fillable = [
        'user_id',
        'gender',
        'target_zones',
        'avoid_training_zones',
        'height',
        'height_unit',
        'current_weight',
        'weight_unit',
        'target_weight',
        'age',
    ];

    protected $casts = [
        'target_zones' => 'array',
        'avoid_training_zones' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
