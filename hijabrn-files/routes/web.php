<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use Illuminate\Support\Facades\Route;

// ── Guest routes ────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Static pages (public) ───────────────────────────────────
Route::get('/', [HomeController::class, 'index']);
Route::get('/about',  fn() => view('about'));
Route::get('/kontak', fn() => view('kontak'));
Route::post('/kontak', fn() => back()->with('success','Pesan berhasil dikirim!'));

// ── Produk detail (public) ──────────────────────────────────
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');

// ── User routes (auth + role user) ─────────────────────────
Route::middleware(['auth', 'user.role'])->group(function () {
    Route::get('/cart',          [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add',     [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/{item}/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}',[CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout',                     [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout',                    [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/payment',             [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/payment/upload',     [CheckoutController::class, 'uploadBukti'])->name('checkout.upload');

    Route::get('/orders',         [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// ── Admin routes ────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/produk',             [ProdukAdminController::class, 'index'])->name('admin.produk.index');
    Route::get('/produk/create',      [ProdukAdminController::class, 'create'])->name('admin.produk.create');
    Route::post('/produk',            [ProdukAdminController::class, 'store'])->name('admin.produk.store');
    Route::get('/produk/{produk}/edit',[ProdukAdminController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/produk/{produk}',    [ProdukAdminController::class, 'update'])->name('admin.produk.update');
    Route::delete('/produk/{produk}', [ProdukAdminController::class, 'destroy'])->name('admin.produk.destroy');

    Route::get('/orders',              [OrderAdminController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{order}',      [OrderAdminController::class, 'show'])->name('admin.orders.show');
    Route::put('/orders/{order}/status',[OrderAdminController::class, 'updateStatus'])->name('admin.orders.status');
});
