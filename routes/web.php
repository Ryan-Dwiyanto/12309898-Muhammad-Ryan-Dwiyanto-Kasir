<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PembelianController;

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
    
    Route::resource('produk', ProdukController::class);
Route::post('produk/{produk}/stok', [ProdukController::class, 'updateStok'])->name('produk.updateStok');

    Route::middleware('isadmin')->group(function () {
        Route::resource('user', UserController::class);
    });

    Route::resource('pembelian', PembelianController::class);
});
