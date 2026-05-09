<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class SecondProduct extends Model
{
    protected $table = 'second_products';
    protected $fillable = [
        'product_id',
        'unit',
        'quantity',
        'price',
        'min_stock',
        'type',
        'status_id',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }


}
