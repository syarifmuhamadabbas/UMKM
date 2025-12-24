<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Umkm;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/products', [PublicController::class, 'products'])->name('products.index');
Route::get('/products/{product:slug}', [PublicController::class, 'showProduct'])->name('products.show');
Route::get('/umkm/{umkm:slug}', [PublicController::class, 'showUmkm'])->name('umkm.public.show');

// Dashboard redirect based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('umkm.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('umkms', Admin\UmkmController::class);
    Route::resource('products', Admin\ProductController::class);
    Route::resource('categories', Admin\CategoryController::class);
    Route::resource('users', Admin\UserController::class);
});

// UMKM Owner Routes
Route::middleware(['auth', 'role:umkm_owner'])->prefix('umkm-panel')->name('umkm.')->group(function () {
    Route::get('/dashboard', [Umkm\DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile/create', [Umkm\ProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [Umkm\ProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile', [Umkm\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Umkm\ProfileController::class, 'update'])->name('profile.update');

    // Products routes
    Route::resource('products', Umkm\ProductController::class);
});

// User Profile Routes (for all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/account', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/account', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/account', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

