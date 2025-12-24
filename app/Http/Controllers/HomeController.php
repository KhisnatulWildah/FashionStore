<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['umkm', 'categories', 'images'])
            ->where('is_active', true)
            ->whereHas('umkm', function($q) {
                $q->where('is_active', true);
            })
            ->latest()
            ->take(8)
            ->get();

        // Categories with their products for category sections
        $categoriesWithProducts = Category::withCount('products')
            ->with(['products' => function($query) {
                $query->where('is_active', true)
                    ->whereHas('umkm', function($q) {
                        $q->where('is_active', true);
                    })
                    ->with(['umkm', 'images'])
                    ->latest()
                    ->take(4);
            }])
            ->having('products_count', '>', 0)
            ->orderByDesc('products_count')
            ->take(6)
            ->get();
        
        $categories = $categoriesWithProducts;

        $umkms = Umkm::where('is_active', true)
            ->withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        $stats = [
            'umkm_count' => Umkm::where('is_active', true)->count(),
            'product_count' => Product::where('is_active', true)->count(),
            'category_count' => Category::count(),
        ];

        return view('home', compact('featuredProducts', 'categories', 'umkms', 'stats'));
    }
}
