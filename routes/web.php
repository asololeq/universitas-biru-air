<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'beranda'])->name('public.beranda');
Route::get('/profil', [PublicController::class, 'profil'])->name('public.profil');
Route::get('/program-studi', [PublicController::class, 'programStudi'])->name('public.program-studi');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('public.fasilitas');
Route::get('/berita', [PublicController::class, 'berita'])->name('public.berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'detailBerita'])->name('public.berita.show');
