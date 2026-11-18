<?php

use App\Http\Controllers\Kasir\BuatPesananController;
use App\Http\Controllers\Kasir\DaftarMenuController;
use App\Http\Controllers\Kasir\DaftarPesananController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Login');
})->name('login.form');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::get('/kasir/buat-pesanan', [BuatPesananController::class, 'index'])
    ->middleware('auth')
    ->name('kasir.index');

Route::post('/kasir/buat-pesanan', [BuatPesananController::class, 'store'])
    ->middleware('auth')
    ->name('kasir.store');



Route::get('/kasir/daftar-pesanan', [DaftarPesananController::class, 'index'])
    ->middleware('auth')
    ->name('kasir.daftar-pesanan');


Route::patch('/kasir/pesanan/{pesanan}/status', [DaftarPesananController::class, 'updateStatus'])
    ->middleware('auth')
    ->name('kasir.pesanan.status');




Route::get('/kasir/daftar-menu', [DaftarMenuController::class, 'index'])
    ->middleware('auth')
    ->name('kasir.daftar-menu');
