<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'workout_id',
        'group_name',
        'group_name_fa',
        'title',
        'title_fa',
        'video',
        'duration_seconds',
        'instructions',
        'instructions_fa',
        'sort_order',
    ];

    protected $casts = [
        'instructions'    => 'array',
        'instructions_fa' => 'array',
    ];

    protected $appends = ['video_url_full'];

    public function getVideoUrlFullAttribute()
    {
        return get_uploaded_image_url($this->video, 'exercise_video_upload_dir');
    }

    public function workout()
    {
        return $this->belongsTo(Workout::class);
    }
}
