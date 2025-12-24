<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['umkm', 'categories', 'images'])
            ->where('is_active', true)
            ->whereHas('umkm', function($q) {
                $q->where('is_active', true);
            });

        // Search by keyword
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%")
                  ->orWhereHas('umkm', function($q) use ($keyword) {
                      $q->where('nama_usaha', 'like', "%{$keyword}%");
                  });
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by UMKM
        if ($request->filled('umkm')) {
            $query->whereHas('umkm', function($q) use ($request) {
                $q->where('slug', $request->umkm);
            });
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('harga', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('harga', '<=', $request->max_price);
        }

        // Sorting
        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('harga', 'asc');
                break;
            case 'price_high':
                $query->orderBy('harga', 'desc');
                break;
            case 'name':
                $query->orderBy('nama', 'asc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::orderBy('nama')->get();
        $umkms = Umkm::where('is_active', true)->orderBy('nama_usaha')->get();

        return view('search.index', compact('products', 'categories', 'umkms'));
    }

    public function showProduct($slug)
    {
        $product = Product::with(['umkm', 'categories', 'images'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with(['umkm', 'images'])
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->where(function($q) use ($product) {
                $q->where('umkm_id', $product->umkm_id)
                  ->orWhereHas('categories', function($q) use ($product) {
                      $q->whereIn('categories.id', $product->categories->pluck('id'));
                  });
            })
            ->take(4)
            ->get();

        return view('search.product', compact('product', 'relatedProducts'));
    }

    public function showUmkm($slug)
    {
        $umkm = Umkm::with(['products' => function($q) {
                $q->where('is_active', true)->with(['categories', 'images']);
            }])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('search.umkm', compact('umkm'));
    }
}
