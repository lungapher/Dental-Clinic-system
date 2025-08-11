<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'email', 'phone', 'address_line1', 'address_line2', 'city', 'country', 'is_active'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
