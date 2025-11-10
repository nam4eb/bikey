<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with(['brand', 'category', 'images'])
            ->where('status', 'available');

        if ($request->filled('brand')) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $request->brand));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        // Keyword search: split by spaces, require each token to match any field
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $terms = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $query->where(function ($outer) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%' . $term . '%';
                    $outer->where(function ($inner) use ($like) {
                        $inner->where('name', 'like', $like)
                              ->orWhere('slug', 'like', $like)
                              ->orWhereHas('brand', fn ($q) => $q->where('name', 'like', $like))
                              ->orWhereHas('category', fn ($q) => $q->where('name', 'like', $like));
                    });
                }
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        return $query->latest()->paginate(12);
    }

    /**
     * Display a listing of featured products.
     */
    public function featured(Request $request)
    {
        $limit = (int) ($request->input('limit', 8));
        $limit = max(1, min($limit, 12));

        $query = Product::with(['brand', 'images'])
            ->where('featured', true)
            ->where('status', 'available');

        if ($request->filled('brand')) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $request->brand));
        }

        return $query->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $product->load(['brand', 'category', 'images', 'variants']);
    }
}

