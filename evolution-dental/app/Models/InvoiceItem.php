<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id','admission_item_id','description','quantity','unit_price','discount','total'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
