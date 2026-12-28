<?php

use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductStatusController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'mahasiswa'
        ? redirect()->route('mahasiswa.produk.index')
        : redirect()->route('admin.dashboard');
});

Route::get('/produk/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')->name('produk.show');

Route::view('/test-layout', 'test.layout');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');

    Route::middleware('throttle:6,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register.store');
        Route::post('/login', [AuthController::class, 'login'])->name('login.process');
        Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.process');
    });
});

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
        Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
        Route::get('/produk/tambah', [ProductController::class, 'create'])->name('produk.create');
        Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');
        Route::get('/produk-saya', [ProductController::class, 'myProducts'])->name('produk-saya');
        Route::get('/produk/{product}/edit', [ProductController::class, 'edit'])->name('produk.edit');
        Route::put('/produk/{product}', [ProductController::class, 'update'])->name('produk.update');
        Route::patch('/produk/{product}/terjual', ProductStatusController::class)->name('produk.terjual');
        Route::delete('/produk/{product}', [ProductController::class, 'destroy'])->name('produk.destroy');
        Route::get('/produk/{product}', [ProductController::class, 'show'])->name('produk.show');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('kategori', CategoryController::class)
            ->except(['show'])
            ->parameters(['kategori' => 'category']);
        Route::get('/produk', [AdminProductController::class, 'index'])->name('produk.index');
        Route::patch('/produk/{product}/status', [AdminProductController::class, 'status'])->name('produk.status');
        Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('produk.destroy');
    });

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');