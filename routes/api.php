<?php

use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PromotionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\OrderController;




use Illuminate\Support\Facades\Route;

// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user', [AuthController::class, 'update']);
    Route::post('/user/password', [AuthController::class, 'changePassword']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Customer orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);

    // Payment creation
    Route::post('/payments/create', [\App\Http\Controllers\Api\PaymentController::class, 'create']);
});

// Public API routes
Route::get('/brands/homepage', [BrandController::class, 'homepage']);

Route::get('/brands', [BrandController::class, 'index']);
Route::get('/products/featured', [ProductController::class, 'featured']);
Route::get('/promotions', [PromotionController::class, 'index']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/autocomplete', [ProductController::class, 'autocomplete']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/homepage', [CategoryController::class, 'homepage']);

Route::get('/products/{product:slug}', [ProductController::class, 'show']);

// News
Route::get('/news', [\App\Http\Controllers\Api\NewsController::class, 'index']);
Route::get('/news/{slug}', [\App\Http\Controllers\Api\NewsController::class, 'show']);

// News Comments (protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/news/{news}/comments', [\App\Http\Controllers\Api\NewsCommentController::class, 'store']);
});

// Chat routes (public)
use App\Http\Controllers\Api\ChatController;
Route::post('/chat/start', [ChatController::class, 'start']);
Route::get('/chat/{conversation}/messages', [ChatController::class, 'messages']);
Route::post('/chat/{conversation}/messages', [ChatController::class, 'send']);

// Payment webhooks (public endpoints - secure with signatures in production)
use App\Http\Controllers\Api\PaymentWebhookController;
Route::post('/payments/webhook/vietqr', [PaymentWebhookController::class, 'vietqr']);
Route::post('/payments/webhook/vnpay', [PaymentWebhookController::class, 'vnpay']);
Route::post('/payments/webhook/momo', [PaymentWebhookController::class, 'momo']);
Route::post('/payments/webhook/zalopay', [PaymentWebhookController::class, 'zalopay']);

// Admin orders (protected + permission)
use App\Http\Controllers\Api\AdminOrderController;
Route::middleware(['auth:sanctum', 'can:manage orders'])->group(function () {
    Route::get('/admin/orders', [AdminOrderController::class, 'index']);
    Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show']);
    Route::put('/admin/orders/{order}', [AdminOrderController::class, 'update']);
});
