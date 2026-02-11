<?php

use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;

// Halaman login 
Route::get('/', [AuthController::class, 'login']);
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

// Logout 
Route::post('/logout', [AuthController::class, 'logout']);

// Route yang butuh login 
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    // ================== ROUTE PELANGGAN ================== 
    Route::get('/pelanggan', [PelangganController::class, 'index'])
        ->name('pelanggan.index');

    Route::get('/pelanggan/create', [PelangganController::class, 'create'])
        ->name('pelanggan.create');

    Route::post('/pelanggan', [PelangganController::class, 'store'])
        ->name('pelanggan.store');

    Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])
        ->name('pelanggan.edit');

    Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])
        ->name('pelanggan.update');

    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])
        ->name('pelanggan.destroy');

    // ================== ROUTE PRODUK ================== 
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/barang/create', [BarangController::class, 'create'])
        ->name('barang.create');

    Route::post('/barang', [BarangController::class, 'store'])
        ->name('barang.store');

    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])
        ->name('barang.edit');

    Route::put('/barang/{id}', [BarangController::class, 'update'])
        ->name('barang.update');

    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])
        ->name('barang.destroy');

        // Route::get('/penjualan', [PenjualanController::class, 'index'])
        // ->name('penjualan.index');
    Route::resource('penjualan', PenjualanController::class);

});