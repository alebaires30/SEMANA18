<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'product_id',
        'quantity_ordered',
        'total_paid',
        'customer_name',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
