<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['umkm', 'images', 'categories'])
            ->active()
            ->whereHas('umkm', fn($q) => $q->where('is_active', true))
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        $umkms = Umkm::where('is_active', true)
            ->withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        $stats = [
            'total_umkm' => Umkm::where('is_active', true)->count(),
            'total_products' => Product::where('is_active', true)->count(),
            'total_categories' => Category::count(),
        ];

        return view('welcome', compact('featuredProducts', 'categories', 'umkms', 'stats'));
    }

    public function products(Request $request)
    {
        $query = Product::with(['umkm', 'images', 'categories'])
            ->active()
            ->whereHas('umkm', fn($q) => $q->where('is_active', true));

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.slug', $request->category);
            });
        }

        // Filter by UMKM
        if ($request->filled('umkm')) {
            $query->whereHas('umkm', function ($q) use ($request) {
                $q->where('slug', $request->umkm);
            });
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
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

        // Get active category for breadcrumb
        $activeCategory = null;
        if ($request->filled('category')) {
            $activeCategory = Category::where('slug', $request->category)->first();
        }

        return view('products.index', compact('products', 'categories', 'umkms', 'activeCategory'));
    }

    public function showProduct(Product $product)
    {
        if (!$product->is_active || !$product->umkm->is_active) {
            abort(404);
        }

        $product->load(['umkm', 'images', 'categories']);

        // Related products (same category)
        $relatedProducts = Product::with(['umkm', 'images'])
            ->active()
            ->where('id', '!=', $product->id)
            ->whereHas('categories', function ($q) use ($product) {
                $q->whereIn('categories.id', $product->categories->pluck('id'));
            })
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function showUmkm(Umkm $umkm)
    {
        if (!$umkm->is_active) {
            abort(404);
        }

        $umkm->load('user');

        $products = $umkm->products()
            ->with(['images', 'categories'])
            ->active()
            ->latest()
            ->paginate(12);

        return view('umkm.show', compact('umkm', 'products'));
    }
}
