<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Semua route untuk frontend (tanpa backend CRUD)
| Setiap menu diarahkan ke view di resources/views/pages/
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Agenda Kedepan
Route::get('/agenda', function () {
    return view('pages.agenda');
})->name('agenda');

// Dokumentasi Kegiatan
Route::get('/dokumentasi', function () {
    return view('pages.dokumentasi');
})->name('dokumentasi');

// Cara Berdonasi
Route::get('/donasi', function () {
    return view('pages.donasi');
})->name('donasi');

// Cara Berdonasi
Route::get('/tentang_kami', function () {
    return view('pages.tentang_kami');
})->name('tentang_kami');

// Kontak
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');
