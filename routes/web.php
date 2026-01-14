<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Persuratan\TransaksiSuratController;
use App\Http\Controllers\Persuratan\KategoriSuratController;
use App\Http\Controllers\Persuratan\AsalSuratController;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (Require Authentication)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Transaksi Surat
    Route::resource('surat', TransaksiSuratController::class);

    // Update Disposisi
    Route::put('/surat/{surat}/disposisi', [TransaksiSuratController::class, 'updateDisposisi'])
        ->name('surat.disposisi');

    // Kategori
    Route::resource('kategori-surat', KategoriSuratController::class);

    // Asal Surat
    Route::resource('asal-surat', AsalSuratController::class);
});
