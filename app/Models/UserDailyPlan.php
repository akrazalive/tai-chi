<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDailyPlan extends Model
{
    protected $fillable = [
        'user_id',
        'day_number',
        'workout_id',
        'status',
        'scheduled_date',
        'completed_at',
        'daily_note',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workout()
    {
        return $this->belongsTo(Workout::class)->withDefault();
    }

    public function isRestDay(): bool
    {
        return is_null($this->workout_id);
    }
}
