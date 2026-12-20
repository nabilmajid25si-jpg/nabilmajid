<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AnalystController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PasokanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KatalogController;

// Guest
Route::get('/', [AuthController::class, 'home'])->name('home');
Route::get('/auth', [AuthController::class, 'showLogin'])->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

// Login dengan Google (Socialite)
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Lupa Password (reset dengan password baru)
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.update');

// Reset password lewat link email (token)
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetWithToken'])
    ->middleware('throttle:5,1')
    ->name('password.reset.process');

// Logout (POST + CSRF, hanya untuk user yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Guest: Pasokan (data CRUD Pembelian [Eloquent] + Supplier [Query Builder])
Route::get('/pasokan', [PasokanController::class, 'index'])->name('pasokan.index');

// Guest: Katalog Produk (galeri multiple upload)
Route::get('/produk', [KatalogController::class, 'index'])->name('produk.index');

Route::get('/matakuliah', [MatakuliahController::class, 'index']);

Route::get('/matakuliah/{kode}', [MatakuliahController::class, 'show']);

Route::view('/admin', 'admin.dashboard')
    ->name('dashboard')
    ->middleware('checkislogin');

Route::prefix('admin')->middleware(['auth'])->group(function () {
    // Profile (single upload foto) - semua user yang login boleh mengubah fotonya sendiri

    
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile/photo', [ProfileController::class, 'destroy'])->name('profile.photo.destroy');

    // Hanya Admin yang boleh mengelola data user
    Route::middleware(['checkrole:Admin'])->group(function () {
        Route::resource('user', UserController::class);
    });

    // Admin dan Mitra boleh mengelola data operasional
    Route::middleware(['checkrole:Admin,Mitra'])->group(function () {
        Route::resource('product', ProductController::class);
        Route::resource('order', OrderController::class);
        Route::resource('analyst', AnalystController::class);
        Route::resource('supplier', SupplierController::class);  // CRUD 2 - Query Builder
        Route::resource('purchase', PurchaseController::class);  // CRUD 1 - Eloquent
    });
});
