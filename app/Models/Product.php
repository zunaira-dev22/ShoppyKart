<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
         'name',
    'category',
    'price',
    'rate',
    'image',
    'description',
    'emoji',
    'bg_color'

    ];
   
}
