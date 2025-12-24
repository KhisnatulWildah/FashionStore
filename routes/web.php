<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\UmkmController as OwnerUmkmController;
use App\Http\Controllers\Owner\ProductController as OwnerProductController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/product/{slug}', [SearchController::class, 'showProduct'])->name('product.show');
Route::get('/umkm/{slug}', [SearchController::class, 'showUmkm'])->name('umkm.show');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('umkm', AdminUmkmController::class);
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('products', AdminProductController::class);
    
    Route::delete('/product-images/{image}', [AdminProductController::class, 'deleteImage'])->name('products.delete-image');
    Route::post('/product-images/{image}/primary', [AdminProductController::class, 'setPrimaryImage'])->name('products.set-primary');
});

// Owner routes
Route::middleware(['auth', 'role:umkm_owner', 'umkm.check'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    
    // UMKM routes (single UMKM per owner)
    Route::get('/umkm', [OwnerUmkmController::class, 'index'])->name('umkm.index');
    Route::get('/umkm/create', [OwnerUmkmController::class, 'create'])->name('umkm.create');
    Route::post('/umkm', [OwnerUmkmController::class, 'store'])->name('umkm.store');
    Route::get('/umkm/edit', [OwnerUmkmController::class, 'edit'])->name('umkm.edit');
    Route::put('/umkm', [OwnerUmkmController::class, 'update'])->name('umkm.update');
    
    // Product routes
    Route::resource('products', OwnerProductController::class);
    Route::delete('/product-images/{image}', [OwnerProductController::class, 'deleteImage'])->name('products.delete-image');
    Route::post('/product-images/{image}/primary', [OwnerProductController::class, 'setPrimaryImage'])->name('products.set-primary');
});

