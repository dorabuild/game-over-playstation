<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminPaketController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\BillingAktifController;
use App\Http\Controllers\BelumBayarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenjualanProdukController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/admin/paket', [AdminPaketController::class, 'index']);
Route::post('/admin/paket', [AdminPaketController::class, 'store']);
Route::post('/admin/paket/{id_paket}/update', [AdminPaketController::class, 'update']);
Route::post('/admin/paket/{id_paket}/nonaktif', [AdminPaketController::class, 'nonaktif']);

Route::get('/admin/produk', [AdminProdukController::class, 'index']);
Route::post('/admin/produk', [AdminProdukController::class, 'store']);
Route::post('/admin/produk/{id_produk}/update', [AdminProdukController::class, 'update']);
Route::post('/admin/produk/{id_produk}/nonaktif', [AdminProdukController::class, 'nonaktif']);

Route::post('/billing/mulai', [BillingController::class, 'store']);
Route::post('/billing/bayar', [BillingController::class, 'bayar']);
Route::post('/billing/batal', [BillingController::class, 'batal']);
Route::post('/billing/akhiri-belum-bayar', [BillingController::class, 'akhiriBelumBayar']);
Route::post('/billing/tambah-pesanan', [BillingController::class, 'tambahPesanan']);

Route::get('/billing-aktif', [BillingAktifController::class, 'index']);

Route::get('/belum-bayar', [BelumBayarController::class, 'index']);
Route::post('/belum-bayar/lunasi', [BelumBayarController::class, 'lunasi']);

Route::get('/laporan', [LaporanController::class, 'index']);

Route::get('/penjualan-produk', [PenjualanProdukController::class, 'index']);
Route::post('/penjualan-produk', [PenjualanProdukController::class, 'store']);
Route::post('/penjualan-produk/batal', [PenjualanProdukController::class, 'batal']);
