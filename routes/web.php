<?php

use App\Http\Controllers\PenyewaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('penyewaan.index');
});

fitur-login
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/lupa-password', [AuthController::class, 'showForgot'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
=======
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

