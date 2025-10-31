<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return view('landing.index');
});
Route::get('/kategori', function() {
    return view('landing.kategori');
});
Route::get('/artikel', function() {
    return view('landing.artikel');
});
Route::get('/kontak', function() {
    return view('landing.kontak');
});


Route::prefix('admin')->middleware('auth:admin')->group(function () {
    include __DIR__ . "/_/admin.php";
});

//Route untuk login
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class,'loginProses'])->name('login.loginProses');
Route::get('logout', [AuthController::class, 'logout']);
Route::get('/add-admin', [AuthController::class, 'addAdmin']);
