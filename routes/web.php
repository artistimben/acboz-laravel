<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\BlogController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Mağaza rotaları
Route::prefix('store')->name('store.')->group(function () {
    Route::get('/', [StoreController::class, 'index'])->name('index');
    Route::get('/category/{slug}', [StoreController::class, 'category'])->name('category');
    Route::get('/product/{slug}', [StoreController::class, 'product'])->name('product');
    Route::get('/search', [StoreController::class, 'search'])->name('search');
});

// Blog ve SSS rotaları
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
});

Route::get('/sss', [BlogController::class, 'faq'])->name('faq');

// Admin rotaları
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\CategoryController;

// Admin giriş/çıkış
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin paneli (middleware ile korumalı)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Müşteriler
    Route::resource('customers', CustomerController::class);
    
    // Ürünler
    Route::resource('products', AdminProductController::class);
    
    // Kategoriler
    Route::resource('categories', CategoryController::class);
    
    // Blog
    Route::resource('blog', AdminBlogController::class);
    
    // SSS
    Route::resource('faqs', FaqController::class);
});
