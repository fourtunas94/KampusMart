<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Product;
use App\Models\Refund;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingUsersCount = User::where('status_akun', 'menunggu_verifikasi')->count();
        $pendingProductsCount = Product::where('status', 'menunggu_persetujuan')->count();
        $pendingTransactionsCount = Order::where('metode_pembayaran', 'transfer')
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->count();
        $pendingRefundsCount = Refund::where('status', 'diajukan')->count();
        $totalEscrow = Payout::where('status', 'pending')->sum('nominal');
        $recentOrders = Order::with(['buyer', 'seller'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'pendingUsersCount',
            'pendingProductsCount',
            'pendingTransactionsCount',
            'pendingRefundsCount',
            'totalEscrow',
            'recentOrders'
        ));
    }
}
