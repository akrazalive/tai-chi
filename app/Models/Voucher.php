<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'vendor_detail_id',
        'title',
        'description',
        'image',
        'terms_and_conditions',
        'offer_type',
        'discount_value',
        'per_piece_price',
        'total_count',
        'used_count',
        'expiry_date',
        'status',
        'is_trending',
        'is_featured',
        'created_by',
        'updated_by',
        'average_saving_amount'
    ];

    protected $casts = [
        'expiry_date' => 'datetime',
        'discount_value' => 'decimal:2',
        'per_piece_price' => 'decimal:2',
        'total_count' => 'integer',
        'used_count' => 'integer',
        'status' => 'boolean',
        'is_trending' => 'boolean',
        'is_featured' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vendorDetail()
    {
        return $this->belongsTo(VendorDetail::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'voucher_categories', 'voucher_id', 'category_id')->withTimestamps();
    }

    public function branches()
    {
        return $this->belongsToMany(VendorBranch::class, 'voucher_branches', 'voucher_id', 'vendor_branch_id')->withTimestamps();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function favorites()
    {
        return $this->hasMany(VoucherFavorite::class);
    }

    public function redemptions()
    {
        return $this->hasMany(VoucherRedemption::class);
    }

    // Scopes
    public function scopeActive($query)
{
    return $query->where('vouchers.status', 1);
}

public function scopeNotExpired($query)
{
    return $query->where(function ($q) {
        $q->whereNull('vouchers.expiry_date')
          ->orWhere('vouchers.expiry_date', '>', now());
    });
}

    public function scopeAvailablebk($query)
    {
        return $query->where(function($q) {
            $q->whereNull('total_count')
              ->orWhereRaw('used_count < total_count');
        });
    }
    
    public function scopeAvailable($query, $user_id = null)
{
    return $query->where(function ($q) use ($user_id) {

        $q->where(function ($tq) {
            $tq->where('voucher_limit_type', 'total')
               ->where(function ($x) {
                    $x->whereNull('total_count')
                      ->orWhereRaw('used_count < total_count');
               });
        })

        ->orWhere(function ($pq) use ($user_id) {

            $pq->where('voucher_limit_type', 'per_user');

            if ($user_id) {
                $pq->whereRaw("
                    (
                        SELECT COUNT(*)
                        FROM voucher_redemptions vr
                        WHERE vr.voucher_id = vouchers.id
                        AND vr.user_id = ?
                    ) < per_user_limit
                ", [$user_id]);
            } else {
                $pq->whereRaw('per_user_limit > 0');
            }
        });
    });
}

    // Accessors
    public function getIsExpiredAttribute()
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isPast();
    }

    public function getIsAvailableAttribute()
    {
        if (!$this->total_count) {
            return true;
        }
        return $this->used_count < $this->total_count;
    }

    public function getRemainingCountAttribute()
    {
        if (!$this->total_count) {
            return null; // Unlimited
        }
        return max(0, $this->total_count - $this->used_count);
    }

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return get_uploaded_image_url($this->image, 'voucher_image_upload_dir');
    }
}
