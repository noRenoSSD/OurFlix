<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
| Laravel 11 otomatis mengarahkan ke halaman default welcome.blade.php
| saat Route::get('/') ini diakses, kecuali jika kita override.
|
*/

// Rute untuk Halaman Splash (Animasi Pembuka)
// Ini adalah halaman pertama yang akan diakses saat user membuka website.
Route::get('/', function () {
    return view('splash'); // Menampilkan halaman splash.blade.php
});

// Rute untuk Halaman Utama (Homepage)
// Ini adalah halaman yang akan ditampilkan setelah animasi splash selesai.
Route::get('/home', function () {
    return view('welcome'); // Menampilkan halaman welcome.blade.php
});

// Rute untuk Halaman-halaman Kustom Personal
// Ini adalah rute untuk setiap halaman spesial yang kamu buat di folder 'resources/views/custom'.

// Halaman "Film/Serial Favorit Kita"
Route::get('/our-favorites', function () {
    return view('custom.our-favorites');
});

// Halaman "Our Journey" (Perjalanan Hubungan Kita)
Route::get('/our-journey', function () {
    return view('custom.our-journey');
});

// Halaman "Future Plans" (Rencana Masa Depan Kita)
Route::get('/future-plans', function () {
    return view('custom.future-plans');
});

// Halaman "Galeri Foto"
Route::get('/photo-gallery', function () {
    return view('custom.photo-gallery');
});

// Halaman "Pesan Rahasia"
Route::get('/secret-message', function () {
    return view('custom.secret-message');
});