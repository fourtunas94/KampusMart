<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Notification;
use Illuminate\Http\Request;

class ProductApprovalController extends Controller
{
    // Daftar produk untuk disetujui
    public function index()
    {
        // Urutkan: menunggu persetujuan di atas
        $products = Product::with(['seller', 'category.parent', 'images'])
                           ->orderByRaw("
                               CASE status
                                   WHEN 'menunggu_persetujuan' THEN 1
                                   WHEN 'tersedia' THEN 2
                                   WHEN 'ditolak' THEN 3
                                   WHEN 'dipesan' THEN 4
                                   WHEN 'terjual' THEN 5
                                   ELSE 6
                               END
                           ")
                           ->orderBy('created_at', 'desc')
                           ->get();

        return view('admin.products.index', compact('products'));
    }

    // Detail produk
    public function show($id)
    {
        $product = Product::with(['seller', 'category.parent', 'images'])->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    // Setujui produk
    public function approve($id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'status' => 'tersedia',
            'alasan_penolakan' => null,
        ]);
        Notification::where('tipe', 'produk_menunggu_persetujuan')
            ->where('ref_id', $product->id)
            ->update(['is_read' => true]);

        // Notifikasi ke penjual
        Notification::create([
            'user_id' => $product->seller_id,
            'tipe'    => 'produk_disetujui',
            'judul'   => 'Produk Disetujui',
            'pesan'   => 'Produk Anda "' . $product->nama_produk . '" telah disetujui dan tampil di katalog.',
            'ref_id'  => $product->id,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk ' . $product->nama_produk . ' berhasil disetujui.');
    }

    // Tolak produk
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string'
        ]);

        $product = Product::findOrFail($id);
        $product->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);
        Notification::where('tipe', 'produk_menunggu_persetujuan')
            ->where('ref_id', $product->id)
            ->update(['is_read' => true]);

        // Notifikasi ke penjual
        Notification::create([
            'user_id' => $product->seller_id,
            'tipe'    => 'produk_ditolak',
            'judul'   => 'Produk Ditolak',
            'pesan'   => 'Produk Anda "' . $product->nama_produk . '" ditolak. Alasan: ' . $request->alasan_penolakan,
            'ref_id'  => $product->id,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk ' . $product->nama_produk . ' telah ditolak.');
    }
}