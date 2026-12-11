<?php

use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\OwnerUserController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\PesananController;

// ----------------------------------------------------
// Pengalihan Halaman Utama (Publik)
// ----------------------------------------------------
Route::get('/', function () {
    return redirect()->route('customer.menu', ['no_meja' => session('no_meja', 1)]);
});

Route::get('/menu/{no_meja}', [MenuController::class, 'index'])->name('customer.menu');
Route::get('/keranjang', [CartController::class, 'index'])->name('customer.cart');
Route::post('/keranjang', [CartController::class, 'add'])->name('customer.cart.add'); // Tambah menu
Route::post('/keranjang/catatan', [CartController::class, 'saveNote'])->name('customer.cart.note'); // Simpan catatan dapur
Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('customer.cart.clear'); //hapus semua menu    
Route::patch('/keranjang/{menuId}', [CartController::class, 'update'])->name('customer.cart.update'); //ubah jumlah menu
Route::delete('/keranjang/{menuId}', [CartController::class, 'remove'])->name('customer.cart.remove'); //hapus 1 menu
Route::get('/menu', [MenuController::class, 'index'])->name('customer.menu');
// Customer End

// Authtentication Start 
Route::middleware('guest')->group(function(){
// ----------------------------------------------------
// Grup Route Customer (Publik)
// ----------------------------------------------------
Route::name('customer.')->group(function () {
    // Menu
    Route::get('/menu/{no_meja}', [MenuController::class, 'index'])->name('menu');
    Route::get('/menu', function () {
        return redirect()->route('customer.menu', ['no_meja' => session('no_meja', 1)]);
    })->name('menu.default');

    // Keranjang Belanja (Cart)
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
    Route::post('/keranjang', [CartController::class, 'add'])->name('cart.add');
    Route::post('/keranjang/catatan', [CartController::class, 'saveNote'])->name('cart.note');
    Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');
    Route::patch('/keranjang/{menuId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{menuId}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout & Pesanan
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan');
    Route::post('/pesanan/cari', [PesananController::class, 'search'])->middleware('throttle:5,1')->name('pesanan.search');
});

Route::post('/keranjang', [CartController::class, 'add'])
    ->name('customer.cart.add'); // Tambah menu
// ----------------------------------------------------
// Autentikasi (Auth)
// ----------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'index'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});
Route::middleware('auth')->post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// ----------------------------------------------------
// Grup Route Owner
// ----------------------------------------------------
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'index'])->name('dashboard');
    Route::get('/accounts', [OwnerUserController::class, 'index'])->name('accounts.index');
    Route::post('/accounts', [OwnerUserController::class, 'store'])->name('accounts.store');
    Route::delete('/accounts/{userId}', [OwnerUserController::class, 'destroy'])->name('accounts.destroy');
});

// ----------------------------------------------------
// Grup Route Admin
// ----------------------------------------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('menus', AdminMenuController::class);
    Route::patch('/menus/{menu}/toggle-stock', [AdminMenuController::class, 'toggleStock'])->name('menus.toggleStock');
});

Route::resource('admin/categories', CategoryController::class);
Route::resource('admin/menus', MenuController::class);
Route::patch('admin/menus/{menu}/toggle-stock', [MenuController::class, 'toggleStock'])->name('menus.toggleStock');
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])
    ->name('customer.cart.clear'); //hapus semua menu

Route::patch('/keranjang/{menuId}', [CartController::class, 'update'])
    ->name('customer.cart.update'); //ubah jumlah menu

Route::delete('/keranjang/{menuId}', [CartController::class, 'remove'])
    ->name('customer.cart.remove'); //hapus 1 menu



Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('customer.checkout'); //halaman checkout

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('customer.checkout.store'); //Route untuk proses Pesanan
    
Route::get('/pesanan', [PesananController::class, 'index'])
    ->name('customer.pesanan'); // Halaman daftar pesanan

Route::post('/pesanan/cari', [PesananController::class, 'search']) 
    ->middleware('throttle:5,1')
    ->name('customer.pesanan.search');
// ----------------------------------------------------
// Grup Route Kasir
// ----------------------------------------------------
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->controller(KasirController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::patch('/{pesanan}/konfirmasi', 'konfirmasi')->name('konfirmasi');
    Route::patch('/{pesanan}/tolak', 'tolak')->name('tolak');
    Route::patch('/{pesanan}/bayar-tunai', 'bayarTunai')->name('bayar-tunai');
    Route::get('/{pesanan}/edit', 'edit')->name('edit');
    Route::post('/{pesanan}/item', 'tambahItem')->name('tambah-item');
    Route::patch('/{pesanan}/item/{detail}', 'kurangItem')->name('kurang-item');
    Route::patch('/{pesanan}/bayar-tunai', 'bayarTunai')->name('bayar-tunai');
});
