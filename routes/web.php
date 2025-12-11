<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;

// Public pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/gifts', [PageController::class, 'gifts'])->name('gifts');
Route::get('/customized', [PageController::class, 'customized'])->name('customized');
Route::get('/category/{slug}', [PageController::class, 'category'])->name('category');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/product/{id}', [PageController::class, 'productDetail'])->name('product.detail');
Route::get('/search/products', [ProductController::class, 'search'])->name('products.search');
Route::get('/api/products/filter', [ProductController::class, 'filter'])->name('products.filter');
Route::get('/api/categories/list', [CategoryController::class, 'list'])->name('categories.list');

// Contact form
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Reviews (public can submit, but need approval)
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::post('/checkout/complete', [CartController::class, 'completeCheckout'])->name('checkout.complete');
Route::get('/order/confirmation', [CartController::class, 'orderConfirmation'])->name('order.confirmation');

// Dashboard route (for authenticated users)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin routes (single page for all operations)
Route::prefix('admin')->middleware(['auth', 'verified', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index'); // Admin dashboard page
    Route::get('/contacts', [AdminController::class, 'contacts'])->name('admin.contacts');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('admin.reviews');

    // CRUD operations for products
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // CRUD operations for categories
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Review management
    Route::post('/reviews/{review}/approve', [ReviewController::class, 'approve'])->name('admin.reviews.approve');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

    // Contact management
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');
});
