<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Daftar produk milik penjual
    public function index()
    {
        $sellerId = Auth::guard('web')->id();
        $products = Product::where('seller_id', $sellerId)
                           ->orderBy('created_at', 'desc')
                           ->get();

        return view('seller.products.index', compact('products'));
    }

    // Form tambah produk
    public function create()
    {
        $seller = Auth::guard('web')->user();
        // Ambil subkategori saja (parent_id tidak null)
        $categories = Category::with('parent')
            ->whereNotNull('parent_id')
            ->orderBy('nama')
            ->get();
        $hasPayoutDestination = $seller->hasPayoutDestination();

        return view('seller.products.create', compact('categories', 'hasPayoutDestination'));
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk'       => 'required|string|max:150',
            'deskripsi'         => 'required|string',
            'category_id'       => 'required|exists:categories,id',
            'kondisi'           => 'required|in:baru,seperti_baru,bekas_sangat_baik,bekas_baik,bekas_cukup_baik',
            'harga_awal'        => 'required|numeric|min:0',
            'stok'              => 'required|integer|min:1',
            'metode_penyerahan' => 'required|in:kampus,pengiriman,keduanya',
            'foto_utama'        => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'foto_tambahan.*'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        

        // Simpan produk
        $product = Product::create([
            'seller_id'         => Auth::guard('web')->id(),
            'category_id'       => $validated['category_id'],
            'nama_produk'       => $validated['nama_produk'],
            'deskripsi'         => $validated['deskripsi'],
            'kondisi'           => $validated['kondisi'],
            'harga_awal'        => $validated['harga_awal'],
            'stok'              => $validated['stok'],
            'is_negotiable'     => $request->has('is_negotiable'),
            'metode_penyerahan' => $validated['metode_penyerahan'],
            'pernyataan_jujur'  => $request->has('pernyataan_jujur'),
            'status'            => 'menunggu_persetujuan',
        ]);

        // Simpan foto utama
        $pathUtama = $request->file('foto_utama')->store('products', 'public');
        ProductImage::create([
            'product_id' => $product->id,
            'path_foto'  => $pathUtama,
            'is_primary' => true,
        ]);

        // Simpan foto tambahan (jika ada)
        if ($request->hasFile('foto_tambahan')) {
            foreach ($request->file('foto_tambahan') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path_foto'  => $path,
                    'is_primary' => false,
                ]);
            }
        }

        Notification::notifyAdmins(
            'produk_menunggu_persetujuan',
            'Produk Menunggu Persetujuan',
            'Produk "' . $product->nama_produk . '" diunggah dan menunggu tinjauan admin.',
            $product->id
        );
        Notification::create([
            'user_id' => $product->seller_id,
            'tipe' => 'produk_diajukan',
            'judul' => 'Produk Menunggu Persetujuan',
            'pesan' => 'Produk "' . $product->nama_produk . '" berhasil diajukan dan sedang ditinjau admin.',
            'ref_id' => $product->id,
        ]);

        return redirect()->route('seller.products.index')
            ->with('success', 'Produk berhasil diunggah dan sedang menunggu persetujuan Admin.');
    }
        // Detail produk
    public function show($id)
    {
        $product = Product::with(['images', 'category.parent'])
                          ->where('seller_id', Auth::guard('web')->id())
                          ->findOrFail($id);

        return view('seller.products.show', compact('product'));
    }
}