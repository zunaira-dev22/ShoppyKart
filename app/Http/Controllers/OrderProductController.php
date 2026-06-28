<?php

namespace App\Http\Controllers;
use App\Models\OrderProduct;
use Illuminate\Http\Request;

class OrderProductController extends Controller
{
    public function show(){
      $orderProducts = OrderProduct::with('order')->latest()->get();
        return view('order-products.show', compact('orderProducts'));
    }
}
