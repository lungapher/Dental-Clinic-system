<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id','patient_id','visit_id','test_name','external_lab_name','external_lab_email','external_lab_phone','expected_at','completed_at','status','result_summary','result_file_path'
    ];

    protected $casts = [
        'expected_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
}
