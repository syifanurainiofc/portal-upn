<?php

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
