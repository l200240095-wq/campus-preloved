<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;

// Halaman utama pengunjung
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Preview layout
Route::get('/test-layout', function () {
    return view('test.layout');
});

// Halaman yang hanya bisa diakses sebelum login
Route::middleware('guest')->group(function () {

    // Registrasi mahasiswa
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login mahasiswa
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Login admin
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'adminLogin'])
        ->name('admin.login.process');
});

// Halaman mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])
            ->name('dashboard');
    });

// Halaman admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');
        
        // Modul Kategori
        Route::resource('kategori', CategoryController::class)
            ->except(['show'])
            ->parameters(['kategori' => 'category']);
    });

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
