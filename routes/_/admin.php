<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| Route Admin
|--------------------------------------------------------------------------
| Semua route yang berhubungan dengan dashboard admin.
| Prefix 'admin' sudah otomatis ditambahkan dari RouteServiceProvider.
*/

Route::get('/', action: [DashboardController::class, 'index']);
Route::get('profile', [DashboardController::class, 'profil']);
Route::get('profile/edit/{id}', [DashboardController::class, 'edit']);
Route::put('profile/{id}', [DashboardController::class, 'update']);

// Artikel CRUD
Route::prefix('artikel')->group(function () {
    Route::get('/', [ArtikelController::class, 'index'])->name('admin.artikel.index');
    Route::get('/create', [ArtikelController::class, 'create'])->name('admin.artikel.create');
    Route::post('/', [ArtikelController::class, 'store'])->name('admin.artikel.store');
    Route::get('/edit/{id}', [ArtikelController::class, 'edit'])->name('admin.artikel.edit');
    Route::put('/{id}', [ArtikelController::class, 'update'])->name('admin.artikel.update');
    Route::delete('/delete/{id}', [ArtikelController::class, 'destroy'])->name('admin.artikel.destroy');
    Route::get('/show/{id}', [ArtikelController::class, 'show']);
});

// Kategori CRUD
Route::prefix('kategori')->group(function () {
    Route::get('/', [KategoriController::class, 'index'])->name('admin.kategori.index');
    Route::get('/create', [KategoriController::class, 'create'])->name('admin.kategori.create');
    Route::post('/', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::get('/edit/{id}', [KategoriController::class, 'edit'])->name('admin.kategori.edit');
    Route::put('/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/delete/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');
    Route::get('/show/{id}', [KategoriController::class, 'show']);
});


// Halaman
Route::get('/halaman', fn() => view('admin.halaman.index'))->name('admin.halaman');

// Kontak
Route::get('/kontak', fn() => view('admin.kontak.index'))->name('admin.kontak');
