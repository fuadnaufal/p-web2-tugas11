<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;

Route::get('/', function () {
    return view('home');
})->name('home');

// ====================================================
// Praktikum 2 - Pertemuan 11/c: Route dengan Parameter
// ====================================================
// Resource route untuk Buku
Route::resource('buku', BukuController::class);

// Custom route untuk filter kategori
Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
     ->name('buku.kategori');
 
// Resource route untuk Anggota (akan dibuat nanti)
Route::resource('anggota', AnggotaController::class);

use App\Http\Controllers\DashboardController;

// ======================
// TUGAS 1 - Pertemuan 11
// ======================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ======================
// TUGAS 3 - Pertemuan 11
// ======================
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');


// Route::resource('buku', BukuController::class);

// Route::get('buku/kategori/{kategori}', [BukuController::class, 'filterByKategori'])
//     ->name('buku.kategori');

// Route::get('/anggota', function () {
//     return view('anggota');
// })->name('anggota.index');

// Route::get('/kategori', function () {
//     // Sesuaikan dengan data yang ingin dikirimkan ke view
//     // $kategori_list = App\Models\Kategori::all();
//     // return view('kategori.index', compact('kategori_list'));
//     return view('kategori.index'); 
// })->name('kategori.index');