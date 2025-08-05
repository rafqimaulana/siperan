<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardDosenController;
use App\Http\Controllers\DashboardKepalaUnitController;
use App\Http\Controllers\GPSController;


// Landing Page
Route::get('/', function () {
    return view('landing');
});
Route::get('/latest-locations', [GPSController::class, 'latest']);

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('auth.login');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Forgot password
Route::get('/forgot', function () {
    return view('auth.forgot');
})->name('auth.forgot');

// Register
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('auth.register');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/gps/store', [GPSController::class, 'store']);
Route::get('/gps/latest', [GPSController::class, 'latest']);
// Route::get('/gps/latest', 'GPSController@latest');


// Route admin
require __DIR__ . '/admin.php';
require __DIR__ . '/kepala-unit.php';
require __DIR__ . '/pegawai.php';
// require __DIR__ . '/api.php';


// Route::middleware(['auth', 'role:dosen'])->get('/dosen/dashboard', [DashboardDosenController::class, 'index'])->name('dosen.dashboard');
// Route::middleware(['auth', 'role:kepala_unit'])->get('/kepala_unit/dashboard', [DashboardKepalaUnitController::class, 'index'])->name('kepalaunit.dashboard');