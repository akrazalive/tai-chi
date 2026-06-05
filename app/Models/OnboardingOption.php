<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardingOption extends Model
{
    protected $fillable = [
        'question_id',
        'option_text',
        'icon_image',
        'sort_order',
    ];

    public function question()
    {
        return $this->belongsTo(OnboardingQuestion::class, 'question_id');
    }
}
