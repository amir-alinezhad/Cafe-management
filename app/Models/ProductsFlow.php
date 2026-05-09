<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductsFlow extends Model
{

    protected $table = 'products_flow';

    protected $fillable = [
        'product_id',
        'type',
        'quantity',
        'unit',
        'price',
        'status_id'
    ];
    public $timestamps = true;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
