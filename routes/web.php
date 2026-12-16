<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\SiteLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'beranda'])->name('public.beranda');
Route::get('/profil', [PublicController::class, 'profil'])->name('public.profil');
Route::get('/program-studi', [PublicController::class, 'programStudi'])->name('public.program-studi');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('public.fasilitas');
Route::get('/berita', [PublicController::class, 'berita'])->name('public.berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'detailBerita'])->name('public.berita.show');
Route::get('/dashboard', fn () => view('dashboard'))->middleware('auth')->name('dashboard');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::middleware(['admin'])->group(function() {
        Route::get('/users', UserManagementController::class)->name('users.index');
        Route::resource('pages', PageController::class);
        Route::resource('study-programs', StudyProgramController::class);
        Route::resource('facilities', FacilityController::class);
        Route::resource('hero-slides', HeroSlideController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('site-links', SiteLinkController::class);
    });

    Route::resource('posts', PostController::class);
});

require __DIR__.'/auth.php';
