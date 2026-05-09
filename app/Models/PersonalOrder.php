<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class PersonalOrder extends Model
{
    protected $table = 'personals_orders';
    protected $fillable=['order_id','personal_id'];


    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function personals()
    {
       return $this->belongsTo(Personal::class, 'personal_id');
    }
}
