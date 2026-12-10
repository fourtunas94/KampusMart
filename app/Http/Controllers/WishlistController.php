<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $items = Wishlist::with(['product.images', 'product.category', 'product.seller'])
            ->where('user_id', Auth::guard('web')->id())
            ->latest()
            ->get();

        return view('wishlist.index', compact('items'));
    }

    public function toggle($productId)
    {
        $userId = Auth::guard('web')->id();
        $product = Product::findOrFail($productId);

        $w = Wishlist::where('user_id', $userId)->where('product_id', $product->id)->first();

        if ($w) {
            $w->delete();
            return back()->with('success', 'Dihapus dari favorit.');
        }

        Wishlist::create(['user_id' => $userId, 'product_id' => $product->id]);
        return back()->with('success', 'Ditambahkan ke favorit.');
    }
}