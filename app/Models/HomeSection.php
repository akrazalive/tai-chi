<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'type',
        'category_id',
        'icon',
        'sort_order',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $appends = ['icon_url'];

    public function getIconUrlAttribute()
    {
        return get_uploaded_image_url($this->icon, 'home_section_icon_upload_dir');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function vouchers()
    {
        return $this->belongsToMany(Voucher::class, 'home_section_vouchers', 'home_section_id', 'voucher_id')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('home_section_vouchers.sort_order', 'asc');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
