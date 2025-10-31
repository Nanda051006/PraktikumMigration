<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DetailPesananController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pelanggan', [PelangganController::class, 'Pelanggan']);
Route::get('/produk' , [ProdukController::class, 'Produk']);
Route::get('/pesanan' , [PesananController::class, 'Pesanan']);
Route::get('/detailpesanan' , [DetailPesananController::class, 'DetailPesanan']);