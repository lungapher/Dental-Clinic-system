<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id', 'first_name', 'last_name', 'gender', 'date_of_birth', 'phone', 'email', 'address', 'insurance_provider_id', 'insurance_member_no', 'is_active'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function insuranceProvider()
    {
        return $this->belongsTo(InsuranceProvider::class);
    }
}
