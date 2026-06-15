<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Workout extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'duration_mins',
        'duration_seconds',
        'calories_burn_estimate',
        'difficulty_level',
        'phase',
        'intensity',
        'thumbnail_image',
        'video_url',
        'is_premium',
        'is_new',
        'status',
    ];

    protected $appends = ['thumbnail_image_url', 'video_url_full'];

    public function getThumbnailImageUrlAttribute()
    {
        return get_uploaded_image_url($this->thumbnail_image, 'workout_image_upload_dir');
    }

    public function getVideoUrlFullAttribute()
    {
        return get_uploaded_image_url($this->video_url, 'workout_video_upload_dir');
    }

    public function exercises()
    {
        return $this->hasMany(Exercise::class)->orderBy('sort_order');
    }

    public function tags()
    {
        return $this->belongsToMany(WorkoutTag::class, 'workout_tag_pivot', 'workout_id', 'workout_tag_id');
    }

    public function getTagsByCategory(string $category)
    {
        return $this->tags->where('category', $category)->pluck('value')->toArray();
    }
}
