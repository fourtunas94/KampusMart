<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CartController extends Controller
{
    /**
     * Menampilkan keranjang pengguna.
     */
    public function index()
    {
        $buyerId = Auth::guard('web')->id();

        $cart = Cart::firstOrCreate([
            'buyer_id' => $buyerId,
        ]);

        $cart->load([
            'items.product.images',
            'items.product.seller',
        ]);

        $total = $cart->items->sum(function ($item) {
            return $item->product
                ? (float) $item->product->harga_awal * $item->qty
                : 0;
        });

        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function add(Request $request, $product_id)
    {
        $buyerId = Auth::guard('web')->id();

        try {
            DB::transaction(function () use ($buyerId, $product_id) {

                $product = Product::whereKey($product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->is_demo) {
                    throw new RuntimeException(
                        'Produk contoh hanya untuk pratinjau dan tidak dapat dibeli.'
                    );
                }

                if ((int) $product->seller_id === (int) $buyerId) {
                    throw new RuntimeException(
                        'Anda tidak dapat membeli produk sendiri.'
                    );
                }

                if ($product->status !== 'tersedia') {
                    throw new RuntimeException(
                        'Produk belum tersedia untuk dibeli.'
                    );
                }

                if ($product->stok < 1) {
                    throw new RuntimeException(
                        'Stok produk sudah habis.'
                    );
                }

                $cart = Cart::firstOrCreate([
                    'buyer_id' => $buyerId,
                ]);

                $cartItem = CartItem::where('cart_id', $cart->id)
                    ->where('product_id', $product->id)
                    ->first();

                if ($cartItem) {

                    if ($cartItem->qty >= $product->stok) {
                        throw new RuntimeException(
                            'Jumlah produk di keranjang sudah mencapai batas stok.'
                        );
                    }

                    $cartItem->increment('qty');

                } else {

                    CartItem::create([
                        'cart_id' => $cart->id,
                        'product_id' => $product->id,
                        'qty' => 1,
                    ]);
                }
            });

        } catch (RuntimeException $e) {

            return back()->with('error', $e->getMessage());

        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Menghapus produk dari keranjang.
     */
    public function remove($item_id)
    {
        $buyerId = Auth::guard('web')->id();

        $cart = Cart::where('buyer_id', $buyerId)->first();

        if (!$cart) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang tidak ditemukan.');
        }

        $item = CartItem::where('cart_id', $cart->id)
            ->where('id', $item_id)
            ->first();

        if (!$item) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $item->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
