<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Semua route aplikasi UTS PWEB - Toko Smartphone
| Alur: Login -> Dashboard -> Pengelolaan -> Profile
*/

// Halaman Login (default)
Route::get('/', [PageController::class, 'login'])->name('login');

// Proses Login (menerima username dari form)
Route::post('/login', [PageController::class, 'doLogin'])->name('login.submit');

// Dashboard (menerima username via request parameter)
Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

// Halaman Pengelolaan Produk Smartphone (render array via @foreach)
Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])->name('pengelolaan');

// Halaman Profile (menerima username via request parameter)
Route::get('/profile', [PageController::class, 'profile'])->name('profile');

// Logout -> kembali ke halaman login
Route::get('/logout', [PageController::class, 'logout'])->name('logout');