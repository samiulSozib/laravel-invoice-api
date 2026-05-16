<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    //
    protected $fillable = [
        'invoice_id',
        'product_name',
        'product_price',
        'quantity',
        'unit_of_measure',
        'discount',
        'discount_type',
        'vat',
        'total'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
