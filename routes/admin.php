<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\MerkMobilController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\MonitoringController; // ← Tambahkan controller monitoring

Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // User Management
    Route::get('/tambah-user', [UserController::class, 'create'])->name('create-user');  // Sesuai blade
    Route::post('/tambah-user', [UserController::class, 'store'])->name('store-user');
    Route::get('/edit-user/{id}', [UserController::class, 'edit'])->name('edit-user');
    Route::put('/edit-user/{id}', [UserController::class, 'update'])->name('update-user');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    // Master Data
    Route::resource('jurusan', JurusanController::class);
    Route::resource('prodi', ProdiController::class);
    Route::resource('lokasi', LokasiController::class);

    // Kendaraan dan Merk Mobil
    Route::resource('kendaraan', KendaraanController::class);
    
    // Merk Mobil sebagai nested resource dalam Kendaraan
    Route::prefix('kendaraan')->name('kendaraan.')->group(function () {
        Route::resource('merk-mobil', MerkMobilController::class);
    });

    // Monitoring Kendaraan
    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
});
