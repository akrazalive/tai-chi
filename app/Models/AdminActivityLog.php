<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminActivityLog extends Model
{
    //
    public $appends = ['format_created_at'];
    public function getFormatCreatedAtAttribute()
    {
        return web_date_in_timezone($this->created_at, 'd M, Y, h:i A');
        //return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }
}
