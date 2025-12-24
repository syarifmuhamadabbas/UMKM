<?php

namespace App\Http\Controllers\Umkm;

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
            return redirect()->route('umkm.profile.create')
                ->with('info', 'Silakan lengkapi data UMKM Anda terlebih dahulu.');
        }

        $stats = [
            'total_products' => $umkm->products()->count(),
            'active_products' => $umkm->products()->where('is_active', true)->count(),
            'total_views' => 0, // Could implement view tracking later
        ];

        $recentProducts = $umkm->products()
            ->with(['images', 'categories'])
            ->latest()
            ->take(5)
            ->get();

        return view('umkm.dashboard', compact('umkm', 'stats', 'recentProducts'));
    }
}
