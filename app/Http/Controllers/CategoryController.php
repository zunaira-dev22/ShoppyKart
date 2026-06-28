<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
   public function form(){
    return view('category.form');
   }
  
   public function store(Request $request){
        $category=new Category();
        $category->name=$request->name;
        $category->emoji=$request->emoji;
        $category->save();
        return redirect()->back();
    }
     public function show(){
        $category = Category::all();
        return view('category.show',compact('category'));
    }
    public function delete($id){
        $category =Category::find($id);
        $category->delete();
        return redirect()->back();
    }
    public function edit($id){
    $category =Category::find($id);
    return view('category.edit',compact('category'));
    }
     public function update(Request $request,$id){
        $category= Category::find($id);
        $category->name=$request->name;
        $category->emoji=$request->emoji;
        $category->update();
        return redirect()->route('category.show');
    }
}