<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function store(Request $request){
        $data =session('cart',[]);
        $id=$request->product_id;
        if(isset($data[$id])){
            $data[$id]['quantity']++;
        }
        else{
            $data[$id]=[
                'name'=> $request->name,
                'brand' => $request->brand,
                'price' => $request->price,
                'emoji' => $request->emoji,
                'bg_color' => $request->bg_color,
                'quantity' => 1,

            ];
        }
      session(['cart'=>$data]);
      return response()->json(['success' => true, 'count' => count($data)]);
    
    }
    public function show(){
        $data= session('cart',[]);
        return view('shoppykart.cart',['cart'=> $data]);
    }
    public function update(Request $request, $id)
    {
        $data = session('cart', []);
        if (isset($data[$id])) {
            $data[$id]['quantity'] = max(1, $request->quantity);
        }
        session(['cart' => $data]);
        return redirect()->back();
    }

    public function delete($id)
    {
        $data = session('cart', []);
        unset($data[$id]);
        session(['cart' => $data]);
        return redirect()->back();
    }
}

