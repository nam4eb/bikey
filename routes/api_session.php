<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;

// Routes that need session state (guest carts) but still live under /api prefix
Route::get('/cart', [CartController::class, 'show']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::put('/cart/items/{itemId}', [CartController::class, 'update']);
Route::delete('/cart/items/{itemId}', [CartController::class, 'remove']);

Route::post('/checkout', [CheckoutController::class, 'store']);

