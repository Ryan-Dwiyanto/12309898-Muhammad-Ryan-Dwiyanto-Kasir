<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware('isnotlogin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('islogin');

Route::middleware('islogin')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('penjualan', [OrderController::class, 'index'])->name('penjualan.index');
    Route::resource('produk', ProdukController::class);
    Route::get('penjualan/{order}/struk', [OrderController::class, 'struk'])->name('penjualan.struk');
    
    Route::middleware('isadmin')->group(function () {
        Route::resource('user', UserController::class);
        Route::post('produk/{produk}/stok', [ProdukController::class, 'updateStok'])->name('produk.updateStok');
        
        });
        Route::middleware('iskasir')->group(function(){
        Route::post('penjualan/store-cart', [OrderController::class, 'store'])->name('penjualan.store');
        Route::get('penjualan/pembayaran/{sessionKey}', [OrderController::class, 'pembayaran'])->name('penjualan.pembayaran');
        Route::post('penjualan/bayar', [OrderController::class, 'bayar'])->name('penjualan.bayar');
        Route::get('penjualan/bayar/{sessionKey}', [OrderController::class, 'member'])->name('penjualan.member');
        Route::resource('penjualan', OrderController::class)->except(['store', 'destroy', 'index', 'show']);

    });




});


