<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

Route::middleware(['auth'])->group(function () {
    // Dashboard (semua role)
    Route::get('/', function() {
        if (auth()->user()->isKaryawan()) {
            return redirect()->route('karyawan.portal');
        }
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Portal Karyawan
    Route::get('/portal', [\App\Http\Controllers\KaryawanPortalController::class, 'index'])
        ->middleware('role:karyawan,admin')
        ->name('karyawan.portal');

    // Area Admin (Owner & Accounting)
    Route::middleware('role:owner,accounting')->group(function () {
        Route::get('/karyawan',  [\App\Http\Controllers\DataKaryawanController::class, 'index'])->name('admin.karyawan');
        Route::get('/karyawan/export', [\App\Http\Controllers\DataKaryawanController::class, 'exportExcel'])->name('admin.karyawan.export');
        Route::post('/karyawan', [\App\Http\Controllers\DataKaryawanController::class, 'store'])->name('admin.karyawan.store');
        Route::put('/karyawan/{id}', [\App\Http\Controllers\DataKaryawanController::class, 'update'])->name('admin.karyawan.update');
        Route::delete('/karyawan/{id}', [\App\Http\Controllers\DataKaryawanController::class, 'destroy'])->name('admin.karyawan.destroy');
        
        Route::get('/absensi',   [\App\Http\Controllers\AbsensiController::class, 'index'])->name('admin.absensi');
        Route::get('/absensi/export', [\App\Http\Controllers\AbsensiController::class, 'exportExcel'])->name('admin.absensi.export');
        Route::post('/absensi',  [\App\Http\Controllers\AbsensiController::class, 'store'])->name('admin.absensi.store');
        Route::post('/absensi/import', [\App\Http\Controllers\AbsensiController::class, 'importExcel'])->name('admin.absensi.import');
        Route::delete('/absensi/reset', [\App\Http\Controllers\AbsensiController::class, 'reset'])->name('admin.absensi.reset');
        
        Route::get('/kalkulasi', [\App\Http\Controllers\KalkulasiInsentifController::class, 'index'])->name('admin.kalkulasi');
        Route::post('/kalkulasi/hitung', [\App\Http\Controllers\KalkulasiInsentifController::class, 'hitung'])->name('admin.kalkulasi.hitung');
        Route::post('/kalkulasi/ajukan', [\App\Http\Controllers\KalkulasiInsentifController::class, 'ajukan'])->name('admin.kalkulasi.ajukan');
        
        Route::get('/riwayat',   [\App\Http\Controllers\RiwayatPencairanController::class, 'index'])->name('admin.riwayat');
        Route::get('/riwayat/download/{id}', [\App\Http\Controllers\RiwayatPencairanController::class, 'downloadExcel'])->name('admin.riwayat.download');
    });

    // Pencairan khusus Accounting
    Route::get('/pencairan', [\App\Http\Controllers\PencairanController::class, 'index'])
        ->middleware('role:accounting,admin')
        ->name('admin.pencairan');
    Route::post('/pencairan/proses', [\App\Http\Controllers\PencairanController::class, 'proses'])
        ->middleware('role:accounting,admin')
        ->name('admin.pencairan.proses');

    // Approval khusus Owner
    Route::get('/approval', [\App\Http\Controllers\ApprovalController::class, 'index'])
        ->middleware('role:owner')
        ->name('admin.approval');
    Route::post('/approval/proses', [\App\Http\Controllers\ApprovalController::class, 'proses'])
        ->middleware('role:owner')
        ->name('admin.approval.proses');
        
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
