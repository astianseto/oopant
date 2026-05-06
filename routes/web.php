<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;

// Beranda
Route::get('/', function () {
    $beritaTerbaru = \App\Models\Berita::published()->limit(3)->get();
    return view('home', compact('beritaTerbaru'));
})->name('home');

// Halaman statis
Route::get('/perempuan-adat', fn() => view('perempuan-adat'))->name('perempuan-adat');
Route::get('/pengetahuan-lokal', fn() => view('pengetahuan-lokal'))->name('pengetahuan-lokal');
Route::get('/program', fn() => view('program'))->name('program');
Route::get('/dukung-kami', fn() => view('dukung-kami'))->name('dukung-kami');
Route::get('/donasi', fn() => view('donasi'))->name('donasi');
Route::get('/kontak', fn() => view('kontak'))->name('kontak');

// Berita (pakai controller)
Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.detail');

// Cerita
Route::get('/cerita', fn() => view('cerita.index'))->name('cerita');
Route::get('/cerita/{slug}', fn($slug) => view('cerita.detail', compact('slug')))->name('cerita.detail');
