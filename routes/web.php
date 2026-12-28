<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;

// Halaman utama pengunjung
Route::get('/', function () {
    return view('welcome');
})->name('home');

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

        // Modul Produk
Route::get('/produk', [ProductController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/tambah', [ProductController::class, 'create'])
    ->name('produk.create');

Route::post('/produk', [ProductController::class, 'store'])
    ->name('produk.store');

Route::get('/produk-saya', [ProductController::class, 'myProducts'])
    ->name('produk-saya');

Route::get('/produk/{product}/edit', [ProductController::class, 'edit'])
    ->name('produk.edit');

Route::put('/produk/{product}', [ProductController::class, 'update'])
    ->name('produk.update');

Route::delete('/produk/{product}', [ProductController::class, 'destroy'])
    ->name('produk.destroy');

Route::get('/produk/{product}', [ProductController::class, 'show'])
    ->name('produk.show');  
    });

// Halaman admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');
    });

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');