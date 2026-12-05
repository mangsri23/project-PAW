<?php

use App\Http\Controllers\PenyewaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('penyewaan.index');
});

Route::prefix('penyewaan')->name('penyewaan.')->group(function () {
    // Langkah 1: Pilih Barang
    Route::get('/', [PenyewaanController::class, 'index'])->name('index');

    // Kelola Keranjang
    Route::get('/keranjang', [PenyewaanController::class, 'keranjang'])->name('keranjang');
    Route::post('/keranjang', [PenyewaanController::class, 'storeKeranjang'])->name('keranjang.store');
    Route::delete('/keranjang/kosongkan', [PenyewaanController::class, 'clearKeranjang'])->name('keranjang.clear');
    Route::delete('/keranjang/{id}', [PenyewaanController::class, 'destroyKeranjang'])->name('keranjang.destroy');

    // Langkah 2 -> 3: Proses Data Penyewa & Masuk ke Pembayaran
    Route::post('/checkout', [PenyewaanController::class, 'processCheckout'])->name('checkout.process');

    // Langkah 3: Konfirmasi, Bayar & Struk
    Route::get('/pembayaran/{penyewaan}', [PenyewaanController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/pembayaran/{penyewaan}/konfirmasi', [PenyewaanController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');
});

//ini admin
Route::get('/pengembalian', function () {
    return view('pengembalian');
});

//ini pelanggan
Route::get('/pelanggan/pengembalian', function () {
    return view('pelanggan.pengembalian');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/pengguna/dashboard', function () {
    return view('pengguna.dashboard');
})->name('pengguna.dashboard');
