<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Login');
});

Route::get('/kasir/buat-pesanan', function () {
    return view('kasir.pages.BuatPesanan');
})->name('kasir.index');
