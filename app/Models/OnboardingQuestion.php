<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardingQuestion extends Model
{
    protected $fillable = [
        'question_text',
        'question_type',
        'status',
        'sort_order',
    ];

    public function options()
    {
        return $this->hasMany(OnboardingOption::class, 'question_id')->orderBy('sort_order');
    }
}
