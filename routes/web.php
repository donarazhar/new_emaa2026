<?php

use Illuminate\Support\Facades\Route;

// Pengaturan Controller
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Pengaturan\ActivityLogController;
use App\Http\Controllers\Pengaturan\BackupController;

// Front Office Controllers
use App\Http\Controllers\Persuratan\AsalSuratController;
use App\Http\Controllers\Persuratan\KategoriSuratController;
use App\Http\Controllers\Persuratan\TransaksiSuratController;

// E-Marbot Controllers
use App\Http\Controllers\Marbot\KategoriEselonController;
use App\Http\Controllers\Marbot\KategoriJabatanController;
use App\Http\Controllers\Marbot\MarbotController;
use App\Http\Controllers\Marbot\DataKeluargaController;
use App\Http\Controllers\Marbot\DataAnakController;
use App\Http\Controllers\Marbot\DataOrangTuaController;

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

    /*
    |--------------------------------------------------------------------------
    | E-MARBOT ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('marbot')->name('marbot.')->group(function () {

        // Kategori Jabatan
        Route::resource('kategori-jabatan', KategoriJabatanController::class);

        // Kategori Eselon
        Route::resource('kategori-eselon', KategoriEselonController::class);

        // Data Keluarga (Pasangan)
        Route::prefix('keluarga')->name('keluarga.')->group(function () {
            Route::get('/', [DataKeluargaController::class, 'index'])->name('index');
            Route::get('/create', [DataKeluargaController::class, 'create'])->name('create');
            Route::post('/', [DataKeluargaController::class, 'store'])->name('store');
            Route::get('/{id}', [DataKeluargaController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [DataKeluargaController::class, 'edit'])->name('edit');
            Route::get('/{id}/edit-ajax', [DataKeluargaController::class, 'editAjax'])->name('edit-ajax');
            Route::put('/{id}', [DataKeluargaController::class, 'update'])->name('update');
            Route::delete('/{id}', [DataKeluargaController::class, 'destroy'])->name('destroy');
        });

        // Data Anak
        Route::prefix('anak')->name('anak.')->group(function () {
            Route::get('/', [DataAnakController::class, 'index'])->name('index');
            Route::get('/create', [DataAnakController::class, 'create'])->name('create');
            Route::post('/', [DataAnakController::class, 'store'])->name('store');
            Route::get('/{id}', [DataAnakController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [DataAnakController::class, 'edit'])->name('edit');
            Route::get('/{id}/edit-ajax', [DataAnakController::class, 'editAjax'])->name('edit-ajax');
            Route::put('/{id}', [DataAnakController::class, 'update'])->name('update');
            Route::delete('/{id}', [DataAnakController::class, 'destroy'])->name('destroy');
        });

        // Data Orang Tua
        Route::prefix('orangtua')->name('orangtua.')->group(function () {
            Route::get('/', [DataOrangTuaController::class, 'index'])->name('index');
            Route::get('/create', [DataOrangTuaController::class, 'create'])->name('create');
            Route::post('/', [DataOrangTuaController::class, 'store'])->name('store');
            Route::get('/{id}', [DataOrangTuaController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [DataOrangTuaController::class, 'edit'])->name('edit');
            Route::get('/{id}/edit-ajax', [DataOrangTuaController::class, 'editAjax'])->name('edit-ajax');
            Route::put('/{id}', [DataOrangTuaController::class, 'update'])->name('update');
            Route::delete('/{id}', [DataOrangTuaController::class, 'destroy'])->name('destroy');
        });

        // Data Marbot/Karyawan - Resource Route (harus di bawah)
        Route::get('/', [MarbotController::class, 'index'])->name('index');
        Route::get('/create', [MarbotController::class, 'create'])->name('create');
        Route::post('/', [MarbotController::class, 'store'])->name('store');
        Route::get('/{id}', [MarbotController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [MarbotController::class, 'edit'])->name('edit');
        Route::put('/{id}', [MarbotController::class, 'update'])->name('update');
        Route::delete('/{id}', [MarbotController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | PERSURATAN ROUTES
    |--------------------------------------------------------------------------
    */
    Route::resource('surat', TransaksiSuratController::class);
    Route::put('/surat/{surat}/disposisi', [TransaksiSuratController::class, 'updateDisposisi'])
        ->name('surat.disposisi');
    Route::resource('kategori-surat', KategoriSuratController::class);
    Route::resource('asal-surat', AsalSuratController::class);
});

/*
|--------------------------------------------------------------------------
| PENGATURAN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('pengaturan')->name('pengaturan.')->group(function () {

    // Activity Logs
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])->name('index');
        Route::get('/{id}', [ActivityLogController::class, 'show'])->name('show');
        Route::delete('/{id}', [ActivityLogController::class, 'destroy'])->name('destroy');
        Route::post('/clean', [ActivityLogController::class, 'clean'])->name('clean');
        Route::get('/export/csv', [ActivityLogController::class, 'export'])->name('export');
        Route::get('/api/statistics', [ActivityLogController::class, 'statistics'])->name('statistics');
    });

    // Backup
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::post('/run', [BackupController::class, 'run'])->name('run');
        Route::get('/download/{filename}', [BackupController::class, 'download'])->name('download');
        Route::delete('/{filename}', [BackupController::class, 'destroy'])->name('destroy');
        Route::post('/clean', [BackupController::class, 'clean'])->name('clean');
        Route::get('/monitor', [BackupController::class, 'monitor'])->name('monitor');
    });
});
