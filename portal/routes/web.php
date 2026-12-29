<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TeachingMaterialController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\BeritaController;
use App\Http\Controllers\Public\FasilitasController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PengumumanController;
use App\Http\Controllers\Public\PerangkatAjarController;
use App\Http\Controllers\Public\ProfilController;
use App\Http\Controllers\Public\ProgramStudiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');

Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('program-studi.index');
Route::get('/program-studi/{slug}', [ProgramStudiController::class, 'show'])->name('program-studi.show');

Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');
Route::get('/fasilitas/{slug}', [FasilitasController::class, 'show'])->name('fasilitas.show');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [PengumumanController::class, 'show'])->name('pengumuman.show');

Route::get('/perangkat-ajar', [PerangkatAjarController::class, 'index'])->name('perangkat-ajar.index');
Route::get('/perangkat-ajar/{slug}', [PerangkatAjarController::class, 'show'])->name('perangkat-ajar.show');
Route::get('/perangkat-ajar/{slug}/unduh', [PerangkatAjarController::class, 'download'])->name('perangkat-ajar.download');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Editor hanya mengelola berita dan pengumuman.
    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('posts', PostController::class)->except(['show']);
    });

    // Modul khusus admin.
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('pages', PageController::class)->except(['show']);
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('hero-slides', HeroSlideController::class)->except(['show']);
        Route::resource('testimonials', TestimonialController::class)->except(['show']);
        Route::resource('site-links', SiteLinkController::class)->except(['show']);
        Route::resource('teaching-materials', TeachingMaterialController::class)->except(['show']);
    });
});
