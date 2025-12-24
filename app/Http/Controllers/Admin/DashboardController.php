<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_umkm' => Umkm::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_users' => User::where('role', 'umkm_owner')->count(),
            'active_umkm' => Umkm::where('is_active', true)->count(),
            'active_products' => Product::where('is_active', true)->count(),
        ];

        $recentUmkms = Umkm::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentProducts = Product::with(['umkm', 'categories'])
            ->latest()
            ->take(5)
            ->get();

        // Data for charts
        $productsByCategory = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        $umkmsByMonth = Umkm::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        return view('admin.dashboard', compact(
            'stats',
            'recentUmkms',
            'recentProducts',
            'productsByCategory',
            'umkmsByMonth'
        ));
    }
}
