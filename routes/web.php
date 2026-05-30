<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('beranda');
})->name('home');

// Barang
//Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
Route::resource('barang', BarangController::class);

Route::get('/barang/detail/{nama}', [BarangController::class, 'detail'])->name('barang.detail');

// Filter kategori
Route::get('/kategori/{id}', [BarangController::class, 'barangPerKategori'])
    ->name('kategori.barang');

// Route lain
Route::get('/halo', function () {
    return "Halo! Selamat datang di praktikum laravel pertama anda.";
});

Route::get('/mahasiswa/{nama}', function ($nama) {
   return "Selamat datang, mahasiswa: " . $nama;
});

Route::get('/profile', function () {
    return view('profile', ['nama_user' => 'Mitriadi']);
});

// Kalkulator
Route::get('/kalkulator/{angka1}/{angka2}', function ($angka1, $angka2) {
    return $angka1 + $angka2;
});

use App\Models\Kategori;

Route::get('/kategori/{id}', function ($id) {
    $kategori = Kategori::findOrFail($id);

    $barangs = $kategori->barangs;

    return view('kategori', compact('kategori', 'barangs'));
});