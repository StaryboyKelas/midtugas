<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Login, proses login, dan logout.
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('cek.login')->name('logout');

// Semua halaman di bawah ini wajib login.
Route::middleware('cek.login')->group(function () {
    // Menu khusus Admin.
    Route::middleware('cek.role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('kategori', KategoriController::class)->except('show');
        Route::resource('barang', BarangController::class)->except('show');
        Route::resource('kasir', KasirController::class)->except('show');
        // Admin dapat melihat seluruh transaksi dari semua kasir.
        Route::get('/transaksi', [TransaksiController::class, 'adminHistory'])->name('transaksi.history');
        Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'adminShow'])->name('transaksi.show');
    });

    // Kasir hanya dapat melihat daftar barang.
    Route::middleware('cek.role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'kasir'])->name('dashboard');
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');

        // Transaksi penjualan khusus Kasir.
        Route::prefix('transaksi')->name('transaksi.')->group(function () {
            Route::get('/', [TransaksiController::class, 'index'])->name('index');
            Route::post('/keranjang/{barang}', [TransaksiController::class, 'add'])->name('add');
            Route::put('/keranjang/{barang}', [TransaksiController::class, 'updateCart'])->name('update');
            Route::delete('/keranjang/{barang}', [TransaksiController::class, 'remove'])->name('remove');
            Route::post('/checkout', [TransaksiController::class, 'checkout'])->name('checkout');
            Route::get('/riwayat', [TransaksiController::class, 'history'])->name('history');
            Route::get('/{transaksi}', [TransaksiController::class, 'show'])->name('show');
        });
    });
});

// Arahkan halaman utama sesuai role yang tersimpan di Session.
Route::get('/', function () {
    if (!session('login')) {
        return redirect()->route('login');
    }

    return session('role') === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('kasir.dashboard');
});
