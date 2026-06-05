<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MembershipPurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_plan_id',
        'purchase_code',
        'price',
        'total',
        'user_id',
        'company_id',
        'note',
        'payment_type',
        'payment_response',
        'is_paid',
        'status',
        'created_by',
        'updated_by'
    ];

    public function plan()
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }
}
