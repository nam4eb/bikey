<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Brand::where('active', true)->orderBy('position')->get();
    }

    /**
     * Display a listing of brands for the homepage (only those with products).
     */
    public function homepage()
    {
        // Get active brands that have at least one available product
        $brands = Brand::query()
            ->where('active', true)
            ->whereHas('products', function ($q) {
                $q->where('status', 'available');
            })
            ->orderBy('position')
            ->get();

        // For each brand, load up to 8 latest available products with images
        $brands->each(function ($brand) {
            $brand->setRelation('products', $brand->products()
                ->where('status', 'available')
                ->latest()
                ->take(8)
                ->with(['images'])
                ->get());
        });

        return $brands;
    }
}