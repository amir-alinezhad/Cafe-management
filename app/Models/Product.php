<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'unit', 'min_stock', 'quantity', 'price','status_id'];

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function ingredients()
    {
        return $this->hasMany(MenuItemIngredient::class);
    }

    public function secondProduct()
    {
        return $this->belongsTo(SecondProduct::class, 'second_product_id');
    }
}
