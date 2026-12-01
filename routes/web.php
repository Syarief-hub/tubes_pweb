<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\OwnerUserController;
use Illuminate\Support\Facades\Route;

// Customer (publik) Start
Route::get('/', function () {
    return redirect()->route('customer.menu', ['no_meja' => session('no_meja', 1),]);
});
Route::name('customer.')->group(function () {
    Route::get('/menu/{no_meja}', [MenuController::class, 'index'])->name('menu');
    Route::get('/menu', function () {return redirect()->route('customer.menu', ['no_meja' => session('no_meja', 1),]);})->name('menu.default');
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
    Route::post('/keranjang', [CartController::class, 'add'])->name('cart.add');
    Route::post('/keranjang/catatan', [CartController::class, 'saveNote'])->name('cart.note');
    Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');
    Route::patch('/keranjang/{menuId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{menuId}', [CartController::class, 'remove'])->name('cart.remove');
});
// Customer (publik) End

// Auth Start
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'index'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});
Route::middleware('auth')->post('/logout',[AuthenticatedSessionController::class, 'destroy'])->name('logout');
// Auth End

// Owner Start
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'index'])->name('dashboard');
    Route::get('/accounts', [OwnerUserController::class, 'index'])->name('accounts.index');
    Route::post('/accounts', [OwnerUserController::class, 'store'])->name('accounts.store');
    Route::delete('/accounts/{userId}', [OwnerUserController::class, 'destroy'])->name('accounts.destroy');
});
// Owner End

// Admin Start
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('menus', AdminMenuController::class);
    Route::patch('/menus/{menu}/toggle-stock', [AdminMenuController::class,'toggleStock',])->name('menus.toggleStock');
});
// Admin End

// Kasir Start
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->controller(KasirController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::patch('/{pesanan}/konfirmasi', 'konfirmasi')->name('konfirmasi');
    Route::patch('/{pesanan}/tolak', 'tolak')->name('tolak');
    Route::patch('/{pesanan}/bayar-tunai', 'bayarTunai')->name('bayar-tunai');
    Route::get('/{pesanan}/edit', 'edit')->name('edit');
    Route::delete('/{pesanan}/item/{detail}', 'hapusItem')->name('hapus-item');
    Route::post('/{pesanan}/item', 'tambahItem')->name('tambah-item');
    Route::get('/{pesanan}/hitung', 'hitung')->name('hitung');
});
// Kasir End