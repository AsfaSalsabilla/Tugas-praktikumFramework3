<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('app'); //buat agar langsung kebuka di halaman 'app'
});

Route::get('/home', function () {
    return view('home'); //buat agar langsung kebuka di halaman 'app'
});

Route::get('/buku', [BukuController::class, 'index']); 
Route::get('/tambah_buku', [BukuController::class, 'create']); 
Route::post('/simpan_buku', [BukuController::class, 'store']);

Route::get('/galeri', function () {
    return view('galeri'); // akan memanggil file galeri.blade.php
});

Route::get('/peminjam', [PeminjamController::class, 'create']);
Route::post('/simpan_peminjam', [PeminjamController::class, 'store']);

