<?php

use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DetailPesananController;
use App\Http\Controllers\UserController;

Route::get('/pelanggan', [PelangganController::class, 'index']);
Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/pesanan', [PesananController::class, 'index']);
Route::get('/detail-pesanan', [DetailPesananController::class, 'index']);
Route::get('/user', [UserController::class, 'index']);


