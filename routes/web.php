<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'beranda'])->name('public.beranda');
Route::get('/profil', [PublicController::class, 'profil'])->name('public.profil');
Route::get('/program-studi', [PublicController::class, 'programStudi'])->name('public.program-studi');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('public.fasilitas');
Route::get('/berita', [PublicController::class, 'berita'])->name('public.berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'detailBerita'])->name('public.berita.show');
Route::get('/dashboard', fn () => view('dashboard'))->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', UserManagementController::class)
        ->name('users.index');
});

require __DIR__.'/auth.php';
