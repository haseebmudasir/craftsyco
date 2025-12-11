<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ReviewApiController;

// Public API routes
Route::prefix('v1')->group(function () {
    
    // Products API
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/products/{id}', [ProductApiController::class, 'show']);
    
    // Categories API
    Route::get('/categories', [CategoryApiController::class, 'index']);
    Route::get('/categories/{id}', [CategoryApiController::class, 'show']);
    Route::get('/categories/{id}/products', [CategoryApiController::class, 'products']);
    
    // Reviews API (public can view approved reviews)
    Route::get('/reviews', [ReviewApiController::class, 'index']);
    Route::get('/reviews/{id}', [ReviewApiController::class, 'show']);
    Route::post('/reviews', [ReviewApiController::class, 'store']);
});

// Protected API routes (require authentication)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    
    // User info
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    });
    
    // Products CRUD (authenticated users)
    Route::post('/products', [ProductApiController::class, 'store']);
    Route::put('/products/{product}', [ProductApiController::class, 'update']);
    Route::delete('/products/{product}', [ProductApiController::class, 'destroy']);
    
    // Categories CRUD (authenticated users)
    Route::post('/categories', [CategoryApiController::class, 'store']);
    Route::put('/categories/{category}', [CategoryApiController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryApiController::class, 'destroy']);
    
    // Reviews management (authenticated users)
    Route::put('/reviews/{review}', [ReviewApiController::class, 'update']);
    Route::delete('/reviews/{review}', [ReviewApiController::class, 'destroy']);
    
    // Admin-only routes
    Route::middleware(\App\Http\Middleware\ApiAdminMiddleware::class)->group(function () {
        Route::post('/reviews/{review}/approve', [ReviewApiController::class, 'approve']);
    });
});
