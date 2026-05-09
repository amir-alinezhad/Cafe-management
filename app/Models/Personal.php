<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    protected $fillable = ['name'];
    protected $table = 'personals';



    public function orders()
    {
        return $this->belongsToMany(Order::class, 'personals_orders')->withTimestamps();
    }

    public function personalOrders()
    {
        return $this->hasMany(PersonalOrder::class, 'personal_id');
    }
}
