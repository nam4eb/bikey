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

        // Keyword search: split by spaces, normalize Vietnamese accents, require each token match
        if ($request->filled('search')) {
            $raw = trim($request->input('search'));
            $normalized = \App\Support\TextNormalizer::ascii($raw);
            $terms = preg_split('/\s+/', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $query->where(function ($outer) use ($terms) {
                foreach ($terms as $term) {
                    $like = "%$term%";
                    $outer->where(function ($inner) use ($like) {
                        $inner->where('name_ascii', 'like', $like)
                              ->orWhere('short_desc_ascii', 'like', $like)
                              ->orWhere('slug', 'like', $like)
                              ->orWhereHas('brand', fn ($q) => $q->where('name_ascii', 'like', $like))
                              ->orWhereHas('category', fn ($q) => $q->where('name_ascii', 'like', $like));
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

        // Sorting: price_asc, price_desc, newest (default)
        $sort = $request->input('sort');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        return $query->paginate(12);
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

    public function autocomplete(Request $request)
    {
        $raw = trim((string)$request->input('search'));
        if ($raw === '') return [];
        $normalized = \App\Support\TextNormalizer::ascii($raw);
        $terms = preg_split('/\s+/', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $makeWhere = function($builder) use ($terms){
            $builder->where(function($outer) use ($terms){
                foreach($terms as $term){
                    $like = "%$term%";
                    $outer->where(function($inner) use ($like){
                        $inner->where('name_ascii','like',$like)
                              ->orWhere('slug','like',$like);
                    });
                }
            });
        };

        $products = Product::query()->where('status','available');
        $makeWhere($products);
        $products = $products->orderBy('name')->limit(5)->get(['id','name','slug'])->map(function($p){
            $p->type = 'product';
            return $p;
        });

        $brands = \App\Models\Brand::query();
        $makeWhere($brands);
        $brands = $brands->orderBy('name')->limit(3)->get(['id','name','slug'])->map(function($b){
            $b->type = 'brand';
            return $b;
        });

        $categories = \App\Models\Category::query();
        $makeWhere($categories);
        $categories = $categories->orderBy('name')->limit(3)->get(['id','name','slug'])->map(function($c){
            $c->type = 'category';
            return $c;
        });

        return $products->concat($brands)->concat($categories)->values();
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $product->load(['brand', 'category', 'images', 'variants']);
    }
}

