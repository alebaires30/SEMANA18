<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'unit_price',
        'stock_level',
        'sku_code',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
