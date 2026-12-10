<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PlatformSetting;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index()
    {
        $buyer = Auth::guard('web')->user();
        $buyerId = $buyer->id;
        $hasPayoutDestination = $buyer->hasPayoutDestination();

        $cart = Cart::with([
            'items.product.seller',
            'items.product.images',
        ])->where('buyer_id', $buyerId)->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang Anda kosong.');
        }

        // Kelompokkan produk berdasarkan penjual.
        $itemsBySeller = $cart->items->groupBy(function ($item) {
            return $item->product->seller_id;
        });

        $codAvailable = $itemsBySeller->keys()->every(function ($sellerId) {
            return Order::hasVerifiedTransferForSeller((int) $sellerId);
        });
        $paymentDestinations = PlatformSetting::getPaymentDestinations();
        $bankAvailable = ! empty($paymentDestinations['bank_account_number']);
        $danaAvailable = ! empty($paymentDestinations['dana_number']);
        $defaultPaymentMethod = $bankAvailable
            ? 'transfer'
            : ($danaAvailable ? 'dana' : ($codAvailable ? 'cod' : null));
        $checkoutAvailable = $defaultPaymentMethod !== null;

        $grandTotal = 0;

        foreach ($cart->items as $item) {
            if ($item->product) {
                $grandTotal +=
                    (float) $item->product->harga_awal * $item->qty;
            }
        }

        return view('checkout.index', compact(
            'cart',
            'itemsBySeller',
            'grandTotal',
            'codAvailable',
            'paymentDestinations',
            'bankAvailable',
            'danaAvailable',
            'defaultPaymentMethod',
            'checkoutAvailable',
            'hasPayoutDestination'
        ));
    }

    /**
     * Memproses checkout dan membuat pesanan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'metode_pembayaran' => [
                'required',
                'in:transfer,dana,cod',
            ],
            'metode_penyerahan' => [
                'required',
                'in:kampus,pengiriman',
            ],
        ]);

        $buyerId = Auth::guard('web')->id();
        $selectedPaymentMethod = $validated['metode_pembayaran'];

        if ($selectedPaymentMethod === 'cod' && $validated['metode_penyerahan'] !== 'kampus') {
            return back()->withInput()->withErrors([
                'metode_penyerahan' => 'COD hanya tersedia untuk serah terima langsung di kampus.',
            ]);
        }

        if ($selectedPaymentMethod === 'cod') {
            $validated = array_merge($validated, $request->validate([
                'lokasi_penyerahan' => ['required', 'string', 'max:255'],
                'latitude_penyerahan' => ['required', 'numeric', 'between:3.55,3.575'],
                'longitude_penyerahan' => ['required', 'numeric', 'between:98.65,98.661'],
            ], [
                'latitude_penyerahan.between' => 'Pilih titik temu di area sekitar POLMED atau USU.',
                'longitude_penyerahan.between' => 'Pilih titik temu di area sekitar POLMED atau USU.',
            ]));
        }

        $paymentDestinations = PlatformSetting::getPaymentDestinations();

        if ($selectedPaymentMethod === 'transfer' && empty($paymentDestinations['bank_account_number'])) {
            return back()->withInput()->withErrors([
                'metode_pembayaran' => 'Pembayaran Transfer Bank belum dikonfigurasi admin.',
            ]);
        }

        if ($selectedPaymentMethod === 'dana' && empty($paymentDestinations['dana_number'])) {
            return back()->withInput()->withErrors([
                'metode_pembayaran' => 'Pembayaran DANA belum dikonfigurasi admin.',
            ]);
        }

        $orderPaymentMethod = $selectedPaymentMethod === 'cod' ? 'cod' : 'transfer';
        $paymentChannel = match ($selectedPaymentMethod) {
            'dana' => 'dana',
            'transfer' => 'bank_transfer',
            default => null,
        };

        try {

            $orders = DB::transaction(function () use (
                $buyerId,
                $validated,
                $selectedPaymentMethod,
                $orderPaymentMethod,
                $paymentChannel
            ) {

                // Kunci keranjang agar tidak diproses bersamaan.
                $cart = Cart::where('buyer_id', $buyerId)
                    ->lockForUpdate()
                    ->first();

                if (! $cart) {
                    throw new RuntimeException(
                        'Keranjang tidak ditemukan.'
                    );
                }

                // Ambil item keranjang berdasarkan urutan produk.
                $cartItems = $cart->items()
                    ->orderBy('product_id')
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new RuntimeException(
                        'Keranjang Anda kosong.'
                    );
                }

                $itemsBySeller = [];

                // Periksa dan kunci setiap produk.
                foreach ($cartItems as $cartItem) {

                    $product = Product::whereKey($cartItem->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $product) {
                        throw new RuntimeException(
                            'Salah satu produk tidak ditemukan.'
                        );
                    }

                    if ($product->is_demo) {
                        throw new RuntimeException(
                            'Produk contoh hanya untuk pratinjau dan tidak dapat dibeli.'
                        );
                    }

                    // Cegah pembelian produk sendiri.
                    if ((int) $product->seller_id === (int) $buyerId) {
                        throw new RuntimeException(
                            'Anda tidak dapat membeli produk milik sendiri.'
                        );
                    }

                    // Produk harus tersedia.
                    if ($product->status !== 'tersedia') {
                        throw new RuntimeException(
                            'Produk "'.$product->nama_produk.
                            '" sudah tidak tersedia.'
                        );
                    }

                    // Periksa jumlah stok terbaru.
                    if (
                        $cartItem->qty < 1 ||
                        $cartItem->qty > $product->stok
                    ) {
                        throw new RuntimeException(
                            'Stok produk "'.$product->nama_produk.
                            '" tidak mencukupi. Silakan periksa keranjang.'
                        );
                    }

                    // Periksa metode penyerahan produk.
                    $metodeProduk = $product->metode_penyerahan;
                    $metodePilihan = $validated['metode_penyerahan'];

                    if (
                        $metodeProduk !== 'keduanya' &&
                        $metodeProduk !== $metodePilihan
                    ) {
                        throw new RuntimeException(
                            'Metode penyerahan produk "'.
                            $product->nama_produk.
                            '" tidak sesuai dengan pilihan Anda.'
                        );
                    }

                    $itemsBySeller[$product->seller_id][] = [
                        'cart_item' => $cartItem,
                        'product' => $product,
                    ];
                }

                if ($selectedPaymentMethod === 'cod') {
                    foreach (array_keys($itemsBySeller) as $sellerId) {
                        if (! Order::hasVerifiedTransferForSeller((int) $sellerId)) {
                            throw new RuntimeException(
                                'COD tersedia setelah penjualan pertama seller dibayar dan diverifikasi melalui transfer bank atau DANA.'
                            );
                        }
                    }
                }

                $createdOrders = [];

                // Buat satu pesanan untuk setiap penjual.
                foreach ($itemsBySeller as $sellerId => $items) {

                    $totalHarga = 0;

                    // Buat kode pesanan unik.
                    do {
                        $kodeOrder = 'ORD-'.
                            strtoupper(Str::random(8));
                    } while (
                        Order::where('kode_order', $kodeOrder)->exists()
                    );

                    $order = Order::create([
                        'kode_order' => $kodeOrder,
                        'buyer_id' => $buyerId,
                        'seller_id' => $sellerId,
                        'metode_pembayaran' => $orderPaymentMethod,
                        'metode_penyerahan' => $validated['metode_penyerahan'],
                        'lokasi_penyerahan' => $orderPaymentMethod === 'cod'
                            ? $validated['lokasi_penyerahan']
                            : null,
                        'latitude_penyerahan' => $orderPaymentMethod === 'cod'
                            ? $validated['latitude_penyerahan']
                            : null,
                        'longitude_penyerahan' => $orderPaymentMethod === 'cod'
                            ? $validated['longitude_penyerahan']
                            : null,
                        'status_pesanan' => 'menunggu_konfirmasi_penjual',
                        'status_pembayaran' => 'belum_bayar',
                        'total_harga' => 0,
                        'batas_bayar' => null,
                    ]);

                    foreach ($items as $itemData) {

                        $cartItem = $itemData['cart_item'];
                        $product = $itemData['product'];

                        $qty = (int) $cartItem->qty;
                        $harga = (float) $product->harga_awal;

                        // Simpan harga saat transaksi dibuat.
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $product->id,
                            'qty' => $qty,
                            'harga_awal' => $harga,
                            'harga_transaksi' => $harga,
                        ]);

                        $totalHarga += $harga * $qty;

                        // Kurangi stok sesuai jumlah pesanan.
                        $stokTersisa = (int) $product->stok - $qty;

                        $product->update([
                            'stok' => $stokTersisa,
                            'status' => $stokTersisa > 0
                                ? 'tersedia'
                                : 'dipesan',
                        ]);
                    }

                    // Simpan total pesanan.
                    $order->update([
                        'total_harga' => $totalHarga,
                    ]);

                    // Buat data pembayaran.
                    Payment::create([
                        'order_id' => $order->id,
                        'metode' => $orderPaymentMethod,
                        'kanal_pembayaran' => $paymentChannel,
                        'status' => 'menunggu',
                    ]);

                    Notification::create([
                        'user_id' => $sellerId,
                        'tipe' => 'pesanan_baru',
                        'judul' => 'Pesanan Baru',
                        'pesan' => 'Ada pesanan baru #'.$order->kode_order.' yang menunggu konfirmasi Anda.',
                        'ref_id' => $order->id,
                    ]);

                    Notification::create([
                        'user_id' => $buyerId,
                        'tipe' => 'pesanan_dibuat',
                        'judul' => 'Pesanan Berhasil Dibuat',
                        'pesan' => 'Pesanan #'.$order->kode_order.' menunggu konfirmasi penjual.',
                        'ref_id' => $order->id,
                    ]);

                    $createdOrders[] = $order;
                }

                // Kosongkan keranjang setelah seluruh pesanan berhasil.
                $cart->items()->delete();

                return $createdOrders;
            });

            return redirect()
                ->route('orders.buyer')
                ->with(
                    'success',
                    count($orders).
                    ' pesanan berhasil dibuat. Silakan periksa pesanan Anda.'
                );

        } catch (RuntimeException $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        } catch (Throwable $e) {

            Log::error('Checkout KampusMart gagal', [
                'buyer_id' => $buyerId,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Checkout gagal diproses karena kesalahan sistem. Silakan coba kembali.'
                );
        }
    }
}
