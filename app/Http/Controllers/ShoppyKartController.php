<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShoppyKartController extends Controller
{
    public function index()
    {
        $category = Category::all();
        $product = Product::all();
        $activeCategory = 'all';

        $userWishlistIds = [];
        if (auth()->check()) {
            $userWishlistIds = \App\Models\Wishlist::where('user_id', auth()->id())
                                ->pluck('product_id')
                                ->toArray();
        }

        return view('ShoppyKart.shoppykart', compact('category','product','userWishlistIds','activeCategory'));
    }

    public function category($type){
        $category = Category::all();
        $product = Product::where('category', $type)->get();
        $activeCategory = $type;

        $userWishlistIds = [];
        if (auth()->check()) {
            $userWishlistIds = \App\Models\Wishlist::where('user_id', auth()->id())
                                ->pluck('product_id')
                                ->toArray();
        }

        return view('ShoppyKart.shoppykart', compact('category','product','activeCategory','userWishlistIds'));
    }

    public function details($id)
    {
        $product = Product::find($id);
        $category = Category::all();
        $activeCategory = '';
        return view('ShoppyKart.details', compact('product', 'category', 'activeCategory'));
    }
}