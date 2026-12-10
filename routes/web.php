<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\ProductApprovalController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserVerificationController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\RegistrationFeeController;
use App\Http\Controllers\SellerShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// ======================================================
// 1. PUBLIK
// ======================================================

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{id}', [CatalogController::class, 'show'])->name('catalog.show');

// Toko penjual
Route::get('/toko/{sellerId}', [SellerShopController::class, 'show'])->name('toko.show');

// Halaman statis
Route::view('/syarat-ketentuan', 'pages.syarat')->name('pages.syarat');
Route::view('/faq', 'pages.faq')->name('pages.faq');
Route::view('/tentang', 'pages.tentang')->name('pages.tentang');

// ======================================================
// 2. AUTH PENGGUNA
// ======================================================

Route::middleware('guest:web')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:web')
    ->name('logout');

// ======================================================
// 3. FITUR PENGGUNA
// ======================================================

Route::middleware(['auth:web', 'cek.status'])->group(function () {

    // CHAT
    Route::get('/chats', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chats/start/{product_id}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/chats/{id}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chats/{id}/message', [ChatController::class, 'storeMessage'])->name('chat.message');
    Route::get('/orders/{id}/chat', [ChatController::class, 'startForOrder'])->name('orders.chat');

    // CART
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product_id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{item_id}', [CartController::class, 'remove'])->name('cart.remove');

    // WISHLIST
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{productId}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // CHECKOUT
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // ORDERS
    Route::get('/orders/buyer', [OrderController::class, 'buyerOrders'])->name('orders.buyer');
    Route::get('/orders/seller', [OrderController::class, 'sellerOrders'])->name('orders.seller');
    Route::post('/orders/{id}/accept', [OrderController::class, 'accept'])->name('orders.accept');
    Route::post('/orders/{id}/reject', [OrderController::class, 'reject'])->name('orders.reject');
    Route::post('/orders/{id}/confirm', [OrderController::class, 'confirmReceived'])->name('orders.confirm');
    Route::post('/orders/{id}/ship', [OrderController::class, 'ship'])->name('orders.ship');
    Route::post('/orders/{id}/dispute', [OrderController::class, 'dispute'])->name('orders.dispute');
    Route::post('/orders/{id}/review', [OrderController::class, 'review'])->name('orders.review');

    // PAYMENT
    Route::post('/payments/{order_id}/upload', [PaymentController::class, 'uploadProof'])->name('payments.upload');

    // COD
    Route::post('/payments/{order_id}/cod/buyer', [PaymentController::class, 'confirmCodBuyer'])->name('payments.cod.buyer');
    Route::post('/payments/{order_id}/cod/seller', [PaymentController::class, 'confirmCodSeller'])->name('payments.cod.seller');

    // NOTIFIKASI
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // BIAYA PENDAFTARAN SELLER
    Route::prefix('seller/registration-fee')->name('seller.registration-fee.')->group(function () {
        Route::get('/', [RegistrationFeeController::class, 'show'])->name('show');
        Route::post('/pay', [RegistrationFeeController::class, 'pay'])->name('pay');
    });

    // SELLER PRODUK (wajib boleh jual)
    Route::prefix('seller')->name('seller.')->middleware('pastikan.boleh.jual')->group(function () {
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    });

    // PROFIL
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/bank', [ProfileController::class, 'updateBank'])->name('profile.bank');
});

// ======================================================
// 4. AUTH ADMIN
// ======================================================

Route::middleware('guest:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
});

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth:admin')
    ->name('admin.logout');

// ======================================================
// 5. FITUR ADMIN
// ======================================================

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [AdminNotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // VERIFIKASI USER
    Route::get('/users', [UserVerificationController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [UserVerificationController::class, 'show'])->name('users.show');
    Route::post('/users/{id}/approve', [UserVerificationController::class, 'approve'])->name('users.approve');
    Route::post('/users/{id}/reject', [UserVerificationController::class, 'reject'])->name('users.reject');
    Route::post('/users/{id}/approve-registration-fee', [UserVerificationController::class, 'approveRegistrationFee'])
        ->name('users.approve-registration-fee');

    // PRODUK
    Route::get('/products', [ProductApprovalController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductApprovalController::class, 'show'])->name('products.show');
    Route::post('/products/{id}/approve', [ProductApprovalController::class, 'approve'])->name('products.approve');
    Route::post('/products/{id}/reject', [ProductApprovalController::class, 'reject'])->name('products.reject');

    // KATEGORI
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // TRANSAKSI
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/orders/{id}/confirm-delivery', [TransactionController::class, 'confirmDeliveryReceived'])
        ->name('orders.confirm-delivery');

    // VERIFIKASI PEMBAYARAN
    Route::post('/payments/{order_id}/confirm', [PaymentController::class, 'confirm'])->name('payments.confirm');
    Route::post('/payments/{order_id}/reject', [PaymentController::class, 'rejectProof'])->name('payments.reject');

    // PAYOUT
    Route::get('/payouts', [PayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts/{id}/mark-transferred', [PayoutController::class, 'markTransferred'])->name('payouts.mark-transferred');

    // REFUND
    Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
    Route::post('/refunds/{id}/approve', [RefundController::class, 'approve'])->name('refunds.approve');
    Route::post('/refunds/{id}/reject', [RefundController::class, 'reject'])->name('refunds.reject');
    Route::post('/refunds/{id}/reopen', [RefundController::class, 'reopen'])->name('refunds.reopen');

    // TUJUAN PEMBAYARAN PEMBELI
    Route::get('/payment-settings', [PaymentSettingController::class, 'edit'])->name('payment-settings.edit');
    Route::put('/payment-settings', [PaymentSettingController::class, 'update'])->name('payment-settings.update');
});
