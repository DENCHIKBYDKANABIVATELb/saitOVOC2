<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\FarmerController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PaymentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Public routes
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/farmers', [FarmerController::class, 'index']);
    Route::get('/farmers/{farmer}', [FarmerController::class, 'show']);
    
    // Auth routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    
    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        
        // Cart and orders
        Route::get('/cart', [OrderController::class, 'cart']);
        Route::post('/cart/add', [OrderController::class, 'addToCart']);
        Route::patch('/cart/update', [OrderController::class, 'updateCart']);
        Route::delete('/cart/remove', [OrderController::class, 'removeFromCart']);
        
        Route::get('/orders', [OrderController::class, 'index']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::post('/orders', [OrderController::class, 'store']);
        
        // Payment
        Route::post('/payment/stripe', [PaymentController::class, 'stripe']);
        Route::post('/payment/yukassa', [PaymentController::class, 'yukassa']);
        Route::post('/payment/webhook/stripe', [PaymentController::class, 'stripeWebhook']);
        Route::post('/payment/webhook/yukassa', [PaymentController::class, 'yukassaWebhook']);
        
        // Farmer routes
        Route::middleware('role:farmer')->group(function () {
            Route::get('/farmer/products', [FarmerController::class, 'myProducts']);
            Route::post('/farmer/products', [FarmerController::class, 'store']);
            Route::patch('/farmer/products/{product}', [FarmerController::class, 'update']);
            Route::delete('/farmer/products/{product}', [FarmerController::class, 'destroy']);
            Route::get('/farmer/orders', [FarmerController::class, 'myOrders']);
        });
        
        // Admin routes
        Route::middleware('role:admin')->group(function () {
            Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
            Route::resource('/admin/products', AdminProductController::class);
            Route::resource('/admin/farmers', AdminFarmerController::class);
            Route::resource('/admin/orders', AdminOrderController::class);
        });
    });
});

