<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['table_id', 'menu_item_id', 'name', 'number'];

    public function tables()
    {
        return $this->belongsTo(TablesAndPersonals::class, 'table_id');
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }

public function personals()
{
    return $this->belongsToMany(Personal::class, 'personals_orders')->withTimestamps();
}


    public function personalOrder()
    {
        return $this->hasMany(PersonalOrder::class, 'order_id');

    }


}
