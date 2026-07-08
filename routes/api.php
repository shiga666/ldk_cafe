<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Auth Routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Product Routes (Public)
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{id}', [ProductController::class, 'show']);
Route::get('products/{id}/reviews', [ReviewController::class, 'productReviews']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Cart Routes
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('add', [CartController::class, 'add']);
        Route::put('update', [CartController::class, 'update']);
        Route::delete('remove', [CartController::class, 'remove']);
        Route::delete('clear', [CartController::class, 'clear']);
    });

    // Order Routes
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store']);
        Route::get('{id}', [OrderController::class, 'show']);
        
        // Chef/Admin/Cashier only: update status
        Route::put('{id}/status', [OrderController::class, 'updateStatus'])
            ->middleware('role:superadmin,cashier,chef');
    });

    // Payment Routes
    Route::prefix('payment')->group(function () {
        Route::post('midtrans', [PaymentController::class, 'createMidtrans']);
    });

    // Review Routes
    Route::post('reviews', [ReviewController::class, 'store']);

    // Admin Only Routes
    Route::middleware('role:superadmin')->group(function () {
        Route::post('products', [ProductController::class, 'store']);
        Route::put('products/{id}', [ProductController::class, 'update']);
        Route::delete('products/{id}', [ProductController::class, 'destroy']);
    });
});

// Midtrans Callback (Public)
Route::post('payment/callback', [PaymentController::class, 'callback']);
