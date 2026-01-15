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
// use App\Http\Controllers\Marbot\JabatanController;
// use App\Http\Controllers\Marbot\MutasiController;
// use App\Http\Controllers\Marbot\PenugasanController;
// use App\Http\Controllers\Marbot\PendidikanController;
// use App\Http\Controllers\Marbot\SeminarController;
// use App\Http\Controllers\Marbot\BahasaController;
// use App\Http\Controllers\Marbot\PenghargaanController;
// use App\Http\Controllers\Marbot\PelanggaranController;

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
    | E-MARBOT ROUTES - FASE 1: MASTER DATA (SUDAH AKTIF)
    |--------------------------------------------------------------------------
    */
    Route::prefix('marbot')->name('marbot.')->group(function () {

        // Kategori Jabatan
        Route::prefix('kategori-jabatan')->name('kategori-jabatan.')->group(function () {
            Route::get('/', [KategoriJabatanController::class, 'index'])->name('index');
            Route::get('/create', [KategoriJabatanController::class, 'create'])->name('create');
            Route::post('/', [KategoriJabatanController::class, 'store'])->name('store');
            Route::get('/{id}', [KategoriJabatanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [KategoriJabatanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [KategoriJabatanController::class, 'update'])->name('update');
            Route::delete('/{id}', [KategoriJabatanController::class, 'destroy'])->name('destroy');
        });

        // Kategori Eselon
        Route::prefix('kategori-eselon')->name('kategori-eselon.')->group(function () {
            Route::get('/', [KategoriEselonController::class, 'index'])->name('index');
            Route::get('/create', [KategoriEselonController::class, 'create'])->name('create');
            Route::post('/', [KategoriEselonController::class, 'store'])->name('store');
            Route::get('/{id}', [KategoriEselonController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [KategoriEselonController::class, 'edit'])->name('edit');
            Route::put('/{id}', [KategoriEselonController::class, 'update'])->name('update');
            Route::delete('/{id}', [KategoriEselonController::class, 'destroy'])->name('destroy');
        });

        // Data Marbot/Karyawan - Resource Route
        Route::get('/', [MarbotController::class, 'index'])->name('index');
        Route::get('/create', [MarbotController::class, 'create'])->name('create');
        Route::post('/', [MarbotController::class, 'store'])->name('store');
        Route::get('/{id}', [MarbotController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [MarbotController::class, 'edit'])->name('edit');
        Route::put('/{id}', [MarbotController::class, 'update'])->name('update');
        Route::delete('/{id}', [MarbotController::class, 'destroy'])->name('destroy');

        // ===== FASE 3: DATA KELUARGA =====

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

        /*
        // ===== FASE 4: DATA KEPEGAWAIAN =====
        
        // Jabatan
        Route::prefix('jabatan')->name('jabatan.')->group(function () {
            Route::get('/', [JabatanController::class, 'index'])->name('index');
            Route::get('/create', [JabatanController::class, 'create'])->name('create');
            Route::post('/', [JabatanController::class, 'store'])->name('store');
            Route::get('/{id}', [JabatanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [JabatanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [JabatanController::class, 'update'])->name('update');
            Route::delete('/{id}', [JabatanController::class, 'destroy'])->name('destroy');
        });

        // Mutasi
        Route::prefix('mutasi')->name('mutasi.')->group(function () {
            Route::get('/', [MutasiController::class, 'index'])->name('index');
            Route::get('/create', [MutasiController::class, 'create'])->name('create');
            Route::post('/', [MutasiController::class, 'store'])->name('store');
            Route::get('/{id}', [MutasiController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [MutasiController::class, 'edit'])->name('edit');
            Route::put('/{id}', [MutasiController::class, 'update'])->name('update');
            Route::delete('/{id}', [MutasiController::class, 'destroy'])->name('destroy');
        });

        // Penugasan
        Route::prefix('penugasan')->name('penugasan.')->group(function () {
            Route::get('/', [PenugasanController::class, 'index'])->name('index');
            Route::get('/create', [PenugasanController::class, 'create'])->name('create');
            Route::post('/', [PenugasanController::class, 'store'])->name('store');
            Route::get('/{id}', [PenugasanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PenugasanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PenugasanController::class, 'update'])->name('update');
            Route::delete('/{id}', [PenugasanController::class, 'destroy'])->name('destroy');
        });

        // ===== FASE 5: PENDIDIKAN & PELATIHAN =====
        
        // Riwayat Pendidikan
        Route::prefix('pendidikan')->name('pendidikan.')->group(function () {
            Route::get('/', [PendidikanController::class, 'index'])->name('index');
            Route::get('/create', [PendidikanController::class, 'create'])->name('create');
            Route::post('/', [PendidikanController::class, 'store'])->name('store');
            Route::get('/{id}', [PendidikanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PendidikanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PendidikanController::class, 'update'])->name('update');
            Route::delete('/{id}', [PendidikanController::class, 'destroy'])->name('destroy');
        });

        // Seminar/Pelatihan
        Route::prefix('seminar')->name('seminar.')->group(function () {
            Route::get('/', [SeminarController::class, 'index'])->name('index');
            Route::get('/create', [SeminarController::class, 'create'])->name('create');
            Route::post('/', [SeminarController::class, 'store'])->name('store');
            Route::get('/{id}', [SeminarController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [SeminarController::class, 'edit'])->name('edit');
            Route::put('/{id}', [SeminarController::class, 'update'])->name('update');
            Route::delete('/{id}', [SeminarController::class, 'destroy'])->name('destroy');
        });

        // Bahasa
        Route::prefix('bahasa')->name('bahasa.')->group(function () {
            Route::get('/', [BahasaController::class, 'index'])->name('index');
            Route::get('/create', [BahasaController::class, 'create'])->name('create');
            Route::post('/', [BahasaController::class, 'store'])->name('store');
            Route::get('/{id}', [BahasaController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [BahasaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BahasaController::class, 'update'])->name('update');
            Route::delete('/{id}', [BahasaController::class, 'destroy'])->name('destroy');
        });

        // ===== FASE 6: PENGHARGAAN & SANKSI =====
        
        // Penghargaan
        Route::prefix('penghargaan')->name('penghargaan.')->group(function () {
            Route::get('/', [PenghargaanController::class, 'index'])->name('index');
            Route::get('/create', [PenghargaanController::class, 'create'])->name('create');
            Route::post('/', [PenghargaanController::class, 'store'])->name('store');
            Route::get('/{id}', [PenghargaanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PenghargaanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PenghargaanController::class, 'update'])->name('update');
            Route::delete('/{id}', [PenghargaanController::class, 'destroy'])->name('destroy');
        });

        // Pelanggaran
        Route::prefix('pelanggaran')->name('pelanggaran.')->group(function () {
            Route::get('/', [PelanggaranController::class, 'index'])->name('index');
            Route::get('/create', [PelanggaranController::class, 'create'])->name('create');
            Route::post('/', [PelanggaranController::class, 'store'])->name('store');
            Route::get('/{id}', [PelanggaranController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PelanggaranController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PelanggaranController::class, 'update'])->name('update');
            Route::delete('/{id}', [PelanggaranController::class, 'destroy'])->name('destroy');
        });
        */
    });

    /*
    |--------------------------------------------------------------------------
    | PERSURATAN ROUTES
    |--------------------------------------------------------------------------
    */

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

/*
|--------------------------------------------------------------------------
| PENGATURAN ROUTES (Activity Logs & Backup)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('pengaturan')->name('pengaturan.')->group(function () {

    // Activity Logs
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])
            ->name('index');
        Route::get('/{id}', [ActivityLogController::class, 'show'])
            ->name('show');
        Route::delete('/{id}', [ActivityLogController::class, 'destroy'])
            ->name('destroy');
        Route::post('/clean', [ActivityLogController::class, 'clean'])
            ->name('clean');
        Route::get('/export/csv', [ActivityLogController::class, 'export'])
            ->name('export');
        Route::get('/api/statistics', [ActivityLogController::class, 'statistics'])
            ->name('statistics');
    });

    // Backup
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])
            ->name('index');
        Route::post('/run', [BackupController::class, 'run'])
            ->name('run');
        Route::get('/download/{filename}', [BackupController::class, 'download'])
            ->name('download');
        Route::delete('/{filename}', [BackupController::class, 'destroy'])
            ->name('destroy');
        Route::post('/clean', [BackupController::class, 'clean'])
            ->name('clean');
        Route::get('/monitor', [BackupController::class, 'monitor'])
            ->name('monitor');
    });
});
