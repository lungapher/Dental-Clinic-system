<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id','inventory_item_id','quantity_change','type','reference','meta'
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}
