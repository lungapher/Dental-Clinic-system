<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionItem extends Model
{
    protected $fillable = [
        'admission_id','practice_id','tooth_code','surface','quantity','unit_price','discount','total','status'
    ];
}
