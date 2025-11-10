<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // We only fetch parent categories for the main filter
        return Category::whereNull('parent_id')->with('children')->orderBy('name')->get();
    }

    /**
     * Display a listing of categories for the homepage.
     */
    public function homepage()
    {
        // Fetch parent categories that have products.
        // Eager load a limited number of products for each category.
        return Category::whereNull('parent_id')
            ->whereHas('products') // Only categories with products
            ->with(['products' => function ($query) {
                // Eager load up to 4 products per category, including their essential relations
                $query->where('status', 'available')->with('images', 'brand')->limit(4);
            }])
            ->orderBy('name')
            ->get();
    }
}
