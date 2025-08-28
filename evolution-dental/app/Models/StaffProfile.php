<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffProfile extends Model
{
    protected $fillable = [
        'user_id','branch_id','employment_type','role_type','phone','id_number','hire_date','contract_end_date','is_active'
    ];
}
