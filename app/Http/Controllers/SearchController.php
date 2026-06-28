<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        $product = Product::where('name', 'like', '%' . $query . '%')->get();

        return view('ShoppyKart.search-results', compact('product', 'query'));
    }
}
