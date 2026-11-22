<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MobileApiController;

Route::post('/register', [MobileApiController::class, 'register']);
Route::post('/login', [MobileApiController::class, 'login']);
Route::post('/ganti-password', [MobileApiController::class, 'gantiPassword']);
Route::get('/menus', [MobileApiController::class, 'menus']);
Route::post('/pesanan', [MobileApiController::class, 'storePesanan']);
Route::get('/pesanan-saya', [MobileApiController::class, 'pesananSaya']);
Route::post('/logout', [MobileApiController::class, 'logout']);
