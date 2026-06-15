<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanPurchaseTemp extends Model
{
    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'amount',
        'payment_intent_id',
        'client_secret',
        'status',
    ];
}
