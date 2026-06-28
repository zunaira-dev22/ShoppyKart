<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable =([
        'name',
        'email',
        'address',
        'phone',
        'total',

    ]);
     public function orderProducts()
    {
        return $this->hasMany(OrderProduct::class);
    }
}
