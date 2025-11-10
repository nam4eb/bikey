<?php

use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PromotionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;





use Illuminate\Support\Facades\Route;

// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Public API routes
Route::get('/brands/homepage', [BrandController::class, 'homepage']);

Route::get('/brands', [BrandController::class, 'index']);
Route::get('/products/featured', [ProductController::class, 'featured']);
Route::get('/promotions', [PromotionController::class, 'index']);

Route::get('/products', [ProductController::class, 'index']);





Route::get('/categories', [CategoryController::class, 'index']);

Route::get('/categories/homepage', [CategoryController::class, 'homepage']);

Route::get('/products/{product:slug}', [ProductController::class, 'show']);

// Chat routes (public)
use App\Http\Controllers\Api\ChatController;
Route::post('/chat/start', [ChatController::class, 'start']);
Route::get('/chat/{conversation}/messages', [ChatController::class, 'messages']);
Route::post('/chat/{conversation}/messages', [ChatController::class, 'send']);
