<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function toggle($product_id)
    {
        $userId = Auth::id();

        $existing = Wishlist::where('user_id', $userId)
                             ->where('product_id', $product_id)
                             ->first();

        if ($existing) {
            $existing->delete();
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $product_id,
            ]);
        }

        return back()->with('success', 'Wishlist updated!');
    }

    public function show()
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->with('product')->get();
        return view('wishlist', compact('wishlist'));
    }
}