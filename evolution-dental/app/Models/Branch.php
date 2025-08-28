<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name','code','phone','email','address','city','logo_path','is_active'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'branch_user');
    }
}
