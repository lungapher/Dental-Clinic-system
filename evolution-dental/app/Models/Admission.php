<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'branch_id','patient_id','dentist_id','nurse_id','admitted_at','discharged_at','payment_type','insurance_id','mpesa_phone','status','estimated_total','amount_paid','balance'
    ];

    protected $casts = [
        'admitted_at' => 'datetime',
        'discharged_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(AdmissionItem::class);
    }
}
