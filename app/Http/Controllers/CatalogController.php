<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function home()
    {
        $categories = Category::whereNull('parent_id')->orderBy('nama')->get();
        $products = Product::with(['images', 'category.parent'])
            ->where('status', 'tersedia')
            ->latest()
            ->limit(8)
            ->get();

        return view('home', compact('categories', 'products'));
    }

    public function index(Request $request)
    {
        $q = Product::with(['images', 'category.parent', 'seller'])
            ->where('status', 'tersedia');

        if ($search = $request->input('search')) {
            $q->where(function ($w) use ($search) {
                $w->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $q->whereHas('category', function ($categoryQuery) use ($categoryId) {
                $categoryQuery->where('id', $categoryId)
                    ->orWhere('parent_id', $categoryId);
            });
        }

        if ($kondisi = $request->input('kondisi')) {
            $q->where('kondisi', $kondisi);
        }

        if ($min = $request->input('harga_min')) {
            $q->where('harga_awal', '>=', $min);
        }
        if ($max = $request->input('harga_max')) {
            $q->where('harga_awal', '<=', $max);
        }

        // Sortir
        switch ($request->input('sort')) {
            case 'termurah':   $q->orderBy('harga_awal', 'asc');  break;
            case 'termahal':   $q->orderBy('harga_awal', 'desc'); break;
            case 'terlama':    $q->oldest();                       break;
            default:           $q->latest();
        }

        $products   = $q->paginate(12)->withQueryString();
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->orderBy('nama')
            ->get();

        return view('catalog.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['images', 'category.parent', 'seller'])
            ->where('status', 'tersedia')
            ->findOrFail($id);

        $related = Product::with(['images', 'category.parent'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'tersedia')
            ->limit(4)
            ->get();

        $isWishlisted = false;
        if (auth('web')->check()) {
            $isWishlisted = \App\Models\Wishlist::where('user_id', auth('web')->id())
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('catalog.show', compact('product', 'related', 'isWishlisted'));
    }
}