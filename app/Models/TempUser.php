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
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
    ];

    public function getEmailAttribute($value)
    {
        return EncryptionHelper::decrypt($value);
    }
}
