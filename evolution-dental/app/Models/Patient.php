<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'branch_id','first_name','last_name','other_names','gender','date_of_birth','phone','email','address','national_id','insurance_id','insurance_member_no','insurance_scheme','is_active'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function insurance()
    {
        return $this->belongsTo(Insurance::class);
    }
}
