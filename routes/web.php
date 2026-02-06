<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pelanggan;
use App\Http\Controllers\produk;
use App\Models\pelangganmodel;
use App\Http\Controllers\penjualan;

Route::get('/', function () {
    $pelanggan = pelangganmodel::all();
    $produk = \App\Models\produkmodel::all();
    $penjualan = \App\Models\penjualanmodel::with(['pelanggan', 'produk'])->get();
    $totalPenjualan = \App\Models\penjualanmodel::sum('TotalHarga');
    $totalPelanggan = pelangganmodel::count();
    $totalProduk = \App\Models\produkmodel::count();
    $totalTransaksi = \App\Models\penjualanmodel::count();
    return view('welcome', compact('pelanggan', 'produk', 'penjualan', 'totalPenjualan', 'totalPelanggan', 'totalProduk', 'totalTransaksi'));
});

Route::get('/pelanggan', function () {
    return view('pelanggan');
});

Route::get('/produk', function () {
    return view('produk');
});

Route::get('/datapelanggan/{id}', [Pelanggan::class,'form_edit_pelanggan'])->name('form_edit');


Route::post('/pelanggan', [Pelanggan::class, 'proses_data_pelanggan'])->name('pelanggan.store');

Route::get('/penjualan', [penjualan::class, 'index'])->name('penjualan');
Route::post('/penjualan', [penjualan::class, 'proses_data_penjualan'])->name('penjualan.store');

Route::get('/datapelanggan', [Pelanggan::class, 'tampilkan_pelanggan'])->name('datapelanggan');
Route::post('/datapelanggan/update/{id}', [Pelanggan::class, 'update_data_pelanggan'])->name('pelanggan.update');
Route::get('/datapelanggan/delete/{id}', [Pelanggan::class, 'delete_data_pelanggan'])->name('pelanggan.delete');
Route::post('/produk', [produk::class, 'proses_produk_pelanggan']);
Route::get('/dataproduk', [produk::class, 'lihat_data_produk'])->name('dataproduk');
Route::get('/dataproduk/{id}', [produk::class,'form_update_produk'])->name('form_update_produk');
Route::post('/dataproduk/update/{id}', [produk::class, 'update_data_produk'])->name('produk.update');
Route::get('/dataproduk/delete/{id}', [produk::class, 'delete_data_produk'])->name('produk.delete');