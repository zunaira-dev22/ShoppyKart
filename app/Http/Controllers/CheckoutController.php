<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Mail\OrderConfirmation;
use App\Mail\NewOrderAlert;
use Illuminate\Support\Facades\Mail;


use Illuminate\Http\Request;

class CheckoutController extends Controller
{
  public function form()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        return view('checkout.form', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'address' => 'required|string',
            'phone'   => 'required|string',
        ]);

        $cart = session('cart', []);

        if (count($cart) == 0) {
            return redirect()->route('home')->with('error', 'Cart empty!');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

       
        $order = Order::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'address' => $request->address,
            'phone'   => $request->phone,
            'total'   => $total,
        ]);

       
        foreach ($cart as $id => $item) {
            OrderProduct::create([
                'order_id'   => $order->id,
                'product_id' => $id,
                'name'       => $item['name'],
                'brand'      => $item['brand'] ?? null,
                'price'      => $item['price'],
                'quantity'   => $item['quantity'],
            ]);
        }
         Mail::to($order->email)->send(new OrderConfirmation($order));
             Mail::to('zunairaakhtar560@gmail.com')->send(new NewOrderAlert($order));

       
        session()->forget('cart');

      

        return redirect()->route('home')->with('success', 'Order is place !');
    }
    public function show(){
        $order=Order::all();
        return view('checkout.show', compact('order'));

    }
    public function edit($id){
        $order=Order::findOrFail($id);
   return view('checkout.edit',compact('order'));
    }
    public function delete($id){
        $order=Order::findOrFail($id);
        $order->delete();
        return redirect()->route('checkout.show')->with('success','Order Deleted!');

    }
    public function update(Request $request ,$id){
         $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'address' => 'required|string',
        'phone'   => 'required|string',
    ]);
        $order=Order::findOrFail($id);
        $order->update([
              'name'    => $request->name,
            'email'   => $request->email,
            'address' => $request->address,
            'phone'   => $request->phone,
        
        ]);
        return redirect()->route('checkout.show')->with('success','order updated');


    }
} 

