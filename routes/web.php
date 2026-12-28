<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman utama pengunjung
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/produk', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role === 'mahasiswa') {
        return redirect()->route('mahasiswa.produk.index');
    }

    return redirect()->route('admin.dashboard');
});

// Preview layout
Route::get('/test-layout', function () {
    return view('test.layout');
});

// Halaman sebelum login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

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

        // CRUD Pengguna
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // Modul Kategori
        Route::resource('kategori', CategoryController::class)
            ->except(['show'])
            ->parameters(['kategori' => 'category']);
    });

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');