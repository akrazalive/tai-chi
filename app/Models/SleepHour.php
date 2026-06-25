<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SleepHour extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'title_fa',
        'min_hours',
        'min_hours_fa',
        'max_hours',
        'max_hours_fa',
        'status',
        'sort_order',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
