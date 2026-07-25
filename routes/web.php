<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/geografi', [PageController::class, 'geografi'])->name('geografi');
Route::get('/sejarah', [PageController::class, 'sejarah'])->name('sejarah');
Route::get('/visi-misi', [PageController::class, 'visiMisi'])->name('visi-misi');
Route::get('/potensi', [PageController::class, 'potensi'])->name('potensi');
Route::get('/fasilitas', [PageController::class, 'fasilitas'])->name('fasilitas');
Route::get('/fasilitas/umum', [PageController::class, 'fasilitasUmum'])->name('fasilitas.umum');
Route::get('/fasilitas/kesehatan', [PageController::class, 'fasilitasKesehatan'])->name('fasilitas.kesehatan');
Route::get('/fasilitas/pendidikan', [PageController::class, 'fasilitasPendidikan'])->name('fasilitas.pendidikan');
Route::get('/pemerintahan', [PageController::class, 'pemerintahan'])->name('pemerintahan');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [PageController::class, 'showBerita'])->name('berita.show');
