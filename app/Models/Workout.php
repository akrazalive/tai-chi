<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Workout extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'title',
        'title_fa',
        'subtitle',
        'subtitle_fa',
        'description',
        'description_fa',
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

    public function main_goals()
    {
        return $this->belongsToMany(MainGoal::class, 'workout_main_goals', 'workout_id', 'main_goal_id');
    }

    public function bothering_issues()
    {
        return $this->belongsToMany(BotheringIssue::class, 'workout_bothering_issues', 'workout_id', 'bothering_issue_id');
    }

    public function special_occasions()
    {
        return $this->belongsToMany(SpecialOccasion::class, 'workout_special_occasions', 'workout_id', 'special_occasion_id');
    }

    public function usersWhoFavorited()
    {
        return $this->belongsToMany(User::class, 'user_favorite_workouts', 'workout_id', 'user_id')->withTimestamps();
    }
}
