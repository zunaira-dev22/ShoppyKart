<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\img;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
     public function form(){
        $category = Category::all();
        return view('product.form',compact('category'));
    }
    public function store(Request $request){
        // dd($request->all()); 
        $product = new Product();

        $product->category=$request->category;
        $product->name=$request->name;
        $product->price=$request->price;
        $product->rate=$request->rate;
        $product->description=$request->description;
        $product->bg_color=$request->bg_color;
        $product->emoji=$request->emoji;
      if($request->hasFile('image')){
        $image = $request->file('image');
        $imagename = time().'.'.$image->getClientOriginalExtension();
        $image->move('images', $imagename);
        $product->image = $imagename;
    }
        $product->save();
        return redirect()->back();
    }
    public function show(){
        $product = Product::all();
        return view('product.show',compact('product'));

    }
    public function delete($id){
        $product =Product::find($id);
         File::delete('images/'.$product->image);
        $product->delete();
        return redirect()->route('product.show');

    }
    public function edit($id){
        $product =Product::find($id);
        $category =Category::all();
        return view('product.edit',compact('category','product')); 
    }
     public function update(Request $request,$id){
        $request->validate([
        'category'    => 'required',
        'name'        => 'required',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif', // nullable because image optional in update
        'price'       => 'required|numeric',
        'rate' => 'required',
        'description' => 'required',
        'emoji' => 'required',
    ]);
        $product =  Product::find($id);
        $product->category=$request->category;
        $product->name=$request->name;
        $product->price=$request->price;
        $product->rate=$request->rate;
        $product->description=$request->description;
        $product->emoji=$request->emoji;
        $product->bg_color=$request->bg_color;
        if($request->hasFile('image')){
        $image = $request->file('image');
        $imagename = time().'.'.$image->getClientOriginalExtension();
        $image->move('images', $imagename);
        $product->image = $imagename;
    }
        $product->update();
        return redirect()->route('product.show');
    }
    
}
