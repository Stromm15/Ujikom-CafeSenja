<?php

use App\Http\Controllers\Kasir\BuatPesananController;
use App\Http\Controllers\Kasir\DaftarMenuController;
use App\Http\Controllers\Kasir\DaftarPesananController;
use App\Http\Controllers\Kasir\ResetPasswordController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Login');
})->name('login.form');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');



// Route milik kasir
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {

    // Buat Pesanan
    Route::get('/buat-pesanan', [BuatPesananController::class, 'index'])
        ->name('kasir.index');
    Route::post('/buat-pesanan', [BuatPesananController::class, 'store'])
        ->name('kasir.store');

    // Daftar Pesanan
    Route::get('/daftar-pesanan', [DaftarPesananController::class, 'index'])
        ->name('kasir.daftar-pesanan');
    Route::patch('/pesanan/{pesanan}/status', [DaftarPesananController::class, 'updateStatus'])
        ->name('kasir.pesanan.status');

    // Daftar Menu
    Route::get('/daftar-menu', [DaftarMenuController::class, 'index'])
        ->name('kasir.daftar-menu');

    // Reset Password Pelanggan
    Route::get('/reset-password', [ResetPasswordController::class, 'index'])
        ->name('kasir.reset-password');
    Route::patch('/reset-password/{user}', [ResetPasswordController::class, 'reset'])
        ->name('kasir.reset-password.reset');

    // Ganti Password Kasir
    Route::put('/ganti-password', [ResetPasswordController::class, 'updatePassword'])
        ->name('kasir.ganti-password');
});
