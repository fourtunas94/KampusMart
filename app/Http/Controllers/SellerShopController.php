<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;

class SellerShopController extends Controller
{
    public function show($sellerId)
    {
        $seller = User::findOrFail($sellerId);

        $products = Product::with(['images', 'category'])
            ->where('seller_id', $seller->id)
            ->where('status', 'tersedia')
            ->latest()
            ->paginate(12);

        $totalProduk = Product::where('seller_id', $seller->id)->where('status', 'tersedia')->count();
        $rating = \App\Models\Review::where('seller_id', $seller->id)->avg('rating');

        return view('seller-shop.show', compact('seller', 'products', 'totalProduk', 'rating'));
    }
}