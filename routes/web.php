<?php

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;

// API endpoints that require session (guest cart) but must remain under /api prefix
Route::prefix('api')->middleware(['web'])->group(function () {
    Route::get('/cart', [CartController::class, 'show']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::put('/cart/items/{itemId}', [CartController::class, 'update']);
    Route::delete('/cart/items/{itemId}', [CartController::class, 'remove']);

    Route::post('/checkout', [CheckoutController::class, 'store']);
});

// Catch-all route for the Vue.js frontend
// This will load the Vue app for any non-API, non-admin route.
Route::get('/{any?}', function () {
    return view('app');
})->where('any', '^(?!api/|admin/|build/|storage/|js/|css/|images/|img/|fonts/|favicon\.ico|robots\.txt).*$');

// Order invoice PDF
Route::get('/admin/orders/{order}/invoice', function (Order $order) {
    abort_if(!auth()->user()?->can('manage orders'), 403);
    $order->load('items');
    $pdf = Pdf::loadView('orders.invoice', compact('order'));
    $filename = "invoice-{$order->order_number}.pdf";
    return $pdf->download($filename);
})->name('admin.orders.invoice')->middleware(['web', 'auth']);
