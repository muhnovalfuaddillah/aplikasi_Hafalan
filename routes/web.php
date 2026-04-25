<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\Admin\HalaqohController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EvaluasiHafalanController;
use App\Http\Controllers\Pengurus\SantriController;
use App\Http\Controllers\Pengurus\SetoranHafalanController;


Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {


    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
        // Manajemen Santri
        Route::resource('/santri', App\Http\Controllers\Admin\SantriController::class);
        // Manajemen pengurus
        Route::resource('/pengurus', App\Http\Controllers\Admin\PengurusController::class);

        // Manajemen Halaqah
        Route::resource('/halaqah', App\Http\Controllers\Admin\HalaqahController::class);
        // Manajemen Orang Tua
        Route::resource('/orang-tua', App\Http\Controllers\Admin\OrangTuaController::class);
        // Manajemen Periode Akademik
        Route::resource('/periode', App\Http\Controllers\Admin\PeriodeController::class);
        // Manajemen Laporan Hafalan
        Route::resource('/laporan-hafalan', App\Http\Controllers\Admin\LaporanHafalanController::class);
        // Manajemen Setoran Hafalan
        Route::resource('/setoran', App\Http\Controllers\Admin\SetoranHafalanController::class);
        // Manajemen Evaluasi Hafalan
        Route::get(
            'evaluasi',
            [EvaluasiHafalanController::class, 'index']
        )->name('evaluasi.index');

        Route::get(
            'evaluasi/create/{id_setoran}',
            [EvaluasiHafalanController::class, 'create']
        )->name('evaluasi.create');
        Route::post(
            'evaluasi',
            [EvaluasiHafalanController::class, 'store']
        )->name('evaluasi.store');
        Route::get(
            'evaluasi/{id}',
            [EvaluasiHafalanController::class, 'show']
        )->name('evaluasi.show');

        Route::get(
            'evaluasi/{id}/edit',
            [EvaluasiHafalanController::class, 'edit']
        )->name('evaluasi.edit');
        Route::put(
            'evaluasi/{id}',
            [EvaluasiHafalanController::class, 'update']
        )->name('evaluasi.update');

        Route::delete(
            'evaluasi/{id}',
            [EvaluasiHafalanController::class, 'destroy']
        )->name('evaluasi.destroy');
    });


    Route::middleware(['role:pengurus'])->prefix('pengurus')->group(function () {
        Route::get('/dashboard', function () {
            return view('pengurus.dashboard');
        })->name('pengurus.dashboard');
        // Manajemen Santri
        Route::get('/pengurus/santri', [SantriController::class, 'index'])
            ->name('pengurus.santri.index');
        Route::get('/pengurus/santri/{id}', [SantriController::class, 'show'])
            ->name('pengurus.santri.show');
        // Manajemen Setoran Hafalan
        Route::get('/pengurus/setoran', [SetoranHafalanController::class, 'index'])
            ->name('pengurus.setoran.index');
        Route::get('/pengurus/setoran/create', [SetoranHafalanController::class, 'create'])
            ->name('pengurus.setoran.create');
        Route::get('/pengurus/setoran/{id}', [SetoranHafalanController::class, 'show'])
            ->name('pengurus.setoran.show');
        Route::get('/pengurus/setoran/{id}/edit', [SetoranHafalanController::class, 'edit'])
            ->name('pengurus.setoran.edit');
        Route::put('/pengurus/setoran/{id}', [SetoranHafalanController::class, 'update'])
            ->name('pengurus.setoran.update');
        Route::post('/pengurus/setoran', [SetoranHafalanController::class, 'store'])
            ->name('pengurus.setoran.store');
        Route::delete('/pengurus/setoran/{id}', [SetoranHafalanController::class, 'destroy'])
            ->name('pengurus.setoran.destroy');

        //quota evaluasi

        Route::get('/pengurus/monitoring', [\App\Http\Controllers\Pengurus\EvaluasiHafalanController::class, 'index'])
            ->name('pengurus.monitoring.index');

        Route::get('/pengurus/evaluasi/create/{id_setoran}', [\App\Http\Controllers\Pengurus\EvaluasiHafalanController::class, 'create'])
            ->name('pengurus.evaluasi.create');

        Route::post('/pengurus/evaluasi', [\App\Http\Controllers\Pengurus\EvaluasiHafalanController::class, 'store'])
            ->name('pengurus.evaluasi.store');

        Route::get('/pengurus/evaluasi/{id}', [\App\Http\Controllers\Pengurus\EvaluasiHafalanController::class, 'show'])
            ->name('pengurus.evaluasi.show');

        Route::get('/pengurus/evaluasi/{id}/edit', [\App\Http\Controllers\Pengurus\EvaluasiHafalanController::class, 'edit'])
            ->name('pengurus.evaluasi.edit');

        Route::put('/pengurus/evaluasi/{id}', [\App\Http\Controllers\Pengurus\EvaluasiHafalanController::class, 'update'])
            ->name('pengurus.evaluasi.update');

        Route::delete('/pengurus/evaluasi/{id}', [\App\Http\Controllers\Pengurus\EvaluasiHafalanController::class, 'destroy'])
            ->name('pengurus.evaluasi.destroy');


        Route::get('/dashboard', [App\Http\Controllers\Pengurus\DashboardController::class, 'index'])
            ->name('pengurus.dashboard');
    });
    /**
     * KELOMPOK RUTE ORANG TUA
     * Hanya bisa diakses oleh pengguna dengan role 'orang_tua'
     */
    Route::middleware(['role:orang_tua'])->prefix('orang-tua')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Orangtua\DashboardController::class, 'index'])
            ->name('orang_tua.dashboard');
        Route::get('/orang-tua/anak/{id}', [App\Http\Controllers\Orangtua\DashboardController::class, 'detail'])
            ->name('orang_tua.detail');
    });

    Route::get('/admin/export-setoran', [DashboardController::class, 'exportSetoran'])->name('admin.export.setoran');
    Route::get('/admin/export-setoran-pdf', [DashboardController::class, 'exportSetoranPDF'])->name('admin.export.setoran.pdf');
});
