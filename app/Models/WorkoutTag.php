<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutTag extends Model
{
    protected $fillable = ['name', 'category', 'value', 'sort_order', 'status'];

    public function workouts()
    {
        return $this->belongsToMany(Workout::class, 'workout_tag_pivot', 'workout_tag_id', 'workout_id');
    }
}
