<?php

use Illuminate\Support\Facades\Route;
// Pastikan kedua controller ini di-import!
use App\Http\Controllers\UserController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Route untuk halaman awal (Welcome Laravel)
Route::get('/', function () {
    return view('welcome');
});

// 2. Route untuk menampilkan halaman Login
Route::get('/backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');

// 3. Route untuk memproses data Login (POST)
Route::post('/backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login');

// 4. Route untuk Logout
Route::post('/backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

// 5. Route Beranda dengan Middleware 'auth' agar tidak bisa diakses tanpa login
Route::get('/backend/beranda', [BerandaController::class, 'berandaBackend'])
    ->name('backend.beranda')
    ->middleware('auth');

Route::resource('backend/user', UserController::class, ['as' => 'backend'])->middleware('auth');
Route::get('/backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
