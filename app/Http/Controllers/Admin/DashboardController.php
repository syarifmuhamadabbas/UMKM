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
            'total_users' => User::count(),
            'active_umkm' => Umkm::where('is_active', true)->count(),
            'active_products' => Product::where('is_active', true)->count(),
        ];

        // Recent data
        $recentUmkms = Umkm::with('user')->latest()->take(5)->get();
        $recentProducts = Product::with('umkm')->latest()->take(5)->get();

        // Chart data - products per category
        $categoryData = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(10)
            ->get();

        // Chart data - UMKM per month (last 6 months)
        $monthlyUmkm = Umkm::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUmkms', 'recentProducts', 'categoryData', 'monthlyUmkm'));
    }
}
