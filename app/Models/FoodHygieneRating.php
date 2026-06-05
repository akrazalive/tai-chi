<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class FoodHygieneRating extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'rating_value',
        'description',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'rating_value' => 'integer',
        'status' => 'integer',
    ];

    public function vendorDetails()
    {
        return $this->hasMany(VendorDetail::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }
}
