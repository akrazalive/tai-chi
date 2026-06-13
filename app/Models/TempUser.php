<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\EncryptionHelper;

class TempUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'otp_code',
        'otp_expires_at',
        'temp_token',
        'current_step',
        'onboarding_data',
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
        'onboarding_data' => 'array',
    ];

    public function getEmailAttribute($value)
    {
        return EncryptionHelper::decrypt($value);
    }
}
