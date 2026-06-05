<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorBranch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vendor_detail_id',
        'name',
        'address',
        'latitude',
        'longitude',
        'status',
        'created_by',
        'updated_by'
    ];

    public function vendorDetail()
    {
        return $this->belongsTo(VendorDetail::class);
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
