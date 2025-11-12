<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;

// SEO: robots.txt
Route::get('/robots.txt', function () {
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Sitemap: ' . url('/sitemap.xml'),
    ];
    return response(implode("\n", $lines), 200)->header('Content-Type', 'text/plain');
});

// SEO: simple sitemap.xml
Route::get('/sitemap.xml', function () {
    $urls = [];
    $now = now()->toAtomString();
    $add = function ($loc, $changefreq = 'weekly', $priority = '0.7') use (&$urls, $now) {
        $urls[] = "<url><loc>{$loc}</loc><lastmod>{$now}</lastmod><changefreq>{$changefreq}</changefreq><priority>{$priority}</priority></url>";
    };

    $add(url('/'));
    foreach (Product::where('status', 'available')->select('slug')->latest()->take(500)->get() as $p) {
        $add(url('/products/' . $p->slug), 'weekly', '0.9');
    }
    foreach (Brand::where('active', true)->select('slug')->get() as $b) {
        $add(url('/brands/' . $b->slug), 'weekly', '0.6');
    }
    foreach (Category::select('slug')->get() as $c) {
        $add(url('/categories/' . $c->slug), 'weekly', '0.6');
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        . implode('', $urls)
        . '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
});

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
