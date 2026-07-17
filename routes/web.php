<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\VarianProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserAddressController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk-publik', [HomeController::class, 'produk'])
    ->name('produk.publik');

Route::get('/produk-publik/{id}', [HomeController::class, 'detailProduk'])
    ->name('produk.detail');

Route::view('/tentang', 'user.pages.tentang')
    ->name('tentang');

Route::view('/kontak', 'user.pages.kontak')
    ->name('kontak');

Route::view('/galeri', 'user.pages.galeri')
    ->name('galeri');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');
    
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('cart.add');

    Route::delete('/cart/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    Route::post('/cart/increase/{id}', [CartController::class, 'increase'])
        ->name('cart.increase');

    Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])
        ->name('cart.decrease');

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    Route::get('/checkout', [OrderController::class, 'checkout'])
        ->name('checkout.index');

    Route::post('/checkout', [OrderController::class, 'store'])
        ->name('checkout.store');

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    Route::get('/payment/{order}', [OrderController::class, 'payment'])
        ->name('payment.show');

    /*
    |--------------------------------------------------------------------------
    | PESANAN USER
    |--------------------------------------------------------------------------
    */

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::get('/orders/{order}/print', [OrderController::class, 'printStruk'])
        ->name('orders.print');

    /*
    PROFIL USER
    */

    Route::get('/profile', [ProfileController::class, 'index'])
    ->name('profile');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    
    /*
    ALAMAT USER
    */

    Route::get('/alamat', [UserAddressController::class, 'index'])
        ->name('alamat');

    Route::post('/alamat', [UserAddressController::class, 'store'])
        ->name('alamat.store');

    Route::delete('/alamat/{address}', [UserAddressController::class, 'destroy'])
        ->name('alamat.destroy');

    Route::put('/alamat/{address}/default', [UserAddressController::class, 'setDefault'])
        ->name('alamat.default');
});

    /*
    |--------------------------------------------------------------------------
    | ADMIN AREA
    |--------------------------------------------------------------------------
    */

    Route::middleware(['auth','admin'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('produk', ProdukController::class)
            ->except('show');

        Route::resource('kategori', KategoriController::class)
            ->except('show');

        Route::resource('varian-produk', VarianProdukController::class)
            ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | ORDER MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/orders', [OrderController::class, 'index'])
        ->name('admin.orders');

    Route::get('/admin/orders/export', [OrderController::class, 'export'])
        ->name('admin.orders.export');

    Route::get('/admin/orders/{order}', [OrderController::class, 'show'])
        ->name('admin.orders.show');

    Route::put('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.updateStatus');

    Route::post('/admin/orders/{order}/resi', [OrderController::class, 'updateResi'])
        ->name('admin.orders.updateResi');

    Route::get('/admin/orders/{order}/invoice', [OrderController::class, 'invoice'])
        ->name('admin.orders.invoice');

    /*
    |--------------------------------------------------------------------------
    | BARANG MASUK
    |--------------------------------------------------------------------------
    */

    Route::get('/barang-masuk', [BarangMasukController::class, 'index'])
        ->name('barang-masuk.index');

    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])
        ->name('barang-masuk.store');

    Route::get('/riwayat-barang-masuk', [BarangMasukController::class, 'riwayat'])
        ->name('barang-masuk.riwayat');

    /*
    |--------------------------------------------------------------------------
    | BARANG KELUAR
    |--------------------------------------------------------------------------
    */

    Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])
        ->name('barang-keluar.index');

    Route::post('/barang-keluar', [BarangKeluarController::class, 'store'])
        ->name('barang-keluar.store');

    Route::get('/riwayat-barang-keluar', [BarangKeluarController::class, 'riwayat'])
        ->name('barang-keluar.riwayat');

    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan-stok', [ProdukController::class, 'laporan'])
        ->name('laporan.stok');

    Route::get('/laporan-pdf', [ProdukController::class, 'exportPdf'])
        ->name('laporan.pdf');
});

/*
|--------------------------------------------------------------------------
| MIDTRANS
|--------------------------------------------------------------------------
*/

Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
    ->name('payment.notification');

Route::get('/midtrans/finish', [PaymentController::class, 'finish'])
    ->name('payment.finish');

Route::get('/midtrans/unfinish', [PaymentController::class, 'unfinish'])
    ->name('payment.unfinish');

Route::get('/midtrans/error', [PaymentController::class, 'error'])
    ->name('payment.error');