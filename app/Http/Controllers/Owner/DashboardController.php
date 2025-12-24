<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $umkm = $user->umkm;

        if (!$umkm) {
            return view('owner.dashboard', [
                'umkm' => null,
                'stats' => null,
                'recentProducts' => collect(),
            ]);
        }

        $stats = [
            'total_products' => $umkm->products()->count(),
            'active_products' => $umkm->products()->where('is_active', true)->count(),
            'total_stok' => $umkm->products()->sum('stok'),
            'low_stock' => $umkm->products()->where('stok', '<', 10)->count(),
        ];

        $recentProducts = $umkm->products()
            ->with(['categories', 'images'])
            ->latest()
            ->take(5)
            ->get();

        return view('owner.dashboard', compact('umkm', 'stats', 'recentProducts'));
    }
}
