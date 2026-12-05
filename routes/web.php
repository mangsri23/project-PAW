<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//ini admin
Route::get('/pengembalian', function () {
    return view('pengembalian');
});

//ini pelanggan
Route::get('/pelanggan/pengembalian', function () {
    return view('pelanggan.pengembalian');
});
