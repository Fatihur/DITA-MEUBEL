<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\MonitoringStokController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes(['register' => false]);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', fn() => redirect()->route('dashboard'))->name('home');

    // Transaksi (khusus kasir)
    Route::middleware(['role:kasir'])->group(function () {
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
        Route::get('/transaksi/{transaksi}/cetak', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');
        Route::get('/riwayat-transaksi', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
        Route::get('/api/barang/{barang}', [TransaksiController::class, 'getBarang'])->name('api.barang');
    });



    // Routes khusus pemilik
    Route::middleware(['role:pemilik'])->group(function () {
        // Barang
        Route::resource('barang', BarangController::class);

        // Stok Masuk
        Route::get('/stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
        Route::get('/stok-masuk/create', [StokMasukController::class, 'create'])->name('stok-masuk.create');
        Route::post('/stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store');
        Route::get('/stok-masuk/{stokMasuk}', [StokMasukController::class, 'show'])->name('stok-masuk.show');

        // Monitoring Stok
        Route::get('/monitoring-stok', [MonitoringStokController::class, 'index'])->name('monitoring-stok.index');
        Route::get('/log-stok', [MonitoringStokController::class, 'logStok'])->name('log-stok.index');
        Route::post('/barang/{barang}/adjust-stok', [MonitoringStokController::class, 'adjustStok'])->name('barang.adjust-stok');

        // User Management
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        // Laporan
        Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
        Route::get('/laporan/penjualan/pdf', [LaporanController::class, 'penjualanPdf'])->name('laporan.penjualan.pdf');
        Route::get('/laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
        Route::get('/laporan/stok/pdf', [LaporanController::class, 'stokPdf'])->name('laporan.stok.pdf');
    });
});
