<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk - {{ config('app.name', 'UMKM Lokal') }}</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --light-bg: #f8f9fc;
            --card-bg: #ffffff;
            --text-primary: #1a1d29;
            --text-secondary: #6c757d;
            --border-color: #e3e6f0;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--light-bg);
            color: var(--text-primary);
        }

        .navbar {
            background: #fff !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .price {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
        }

        .badge-category {
            background: rgba(102, 126, 234, 0.12);
            color: var(--primary);
        }

        .form-control,
        .form-select {
            background: #fff;
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        .form-control:focus,
        .form-select:focus {
            background: #fff;
            border-color: var(--primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
        }

        .sidebar-filter {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
        }

        .filter-title {
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .pagination .page-link {
            background: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .nav-link {
            color: var(--text-secondary);
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: #fff;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-shop me-2"></i>UMKM Lokal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span
                    class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active fw-semibold"
                            href="{{ route('products.index') }}">Produk</a></li>
                </ul>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm me-2">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar-filter mb-4">
                    <h6 class="filter-title"><i class="bi bi-search me-2"></i>Pencarian</h6>
                    <form method="GET">
                        <input type="text" name="search" class="form-control mb-3" placeholder="Cari produk..."
                            value="{{ request('search') }}">
                        @if(request('category'))<input type="hidden" name="category"
                        value="{{ request('category') }}">@endif
                        @if(request('umkm'))<input type="hidden" name="umkm" value="{{ request('umkm') }}">@endif
                        <button type="submit" class="btn btn-primary w-100"><i
                                class="bi bi-search me-2"></i>Cari</button>
                    </form>
                </div>

                <div class="sidebar-filter mb-4">
                    <h6 class="filter-title"><i class="bi bi-tags me-2"></i>Kategori</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <a href="{{ route('products.index', request()->except('category')) }}"
                                class="text-decoration-none {{ !request('category') ? 'text-primary fw-semibold' : 'text-secondary' }}">
                                Semua Kategori
                            </a>
                        </li>
                        @foreach($categories as $category)
                            <li class="mb-2">
                                <a href="{{ route('products.index', array_merge(request()->except('category'), ['category' => $category->slug])) }}"
                                    class="text-decoration-none {{ request('category') == $category->slug ? 'text-primary fw-semibold' : 'text-secondary' }}">
                                    {{ $category->nama }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="sidebar-filter">
                    <h6 class="filter-title"><i class="bi bi-sort-down me-2"></i>Urutkan</h6>
                    <form method="GET" id="sortForm">
                        @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
                        @if(request('category'))<input type="hidden" name="category"
                        value="{{ request('category') }}">@endif
                        <select name="sort" class="form-select" onchange="document.getElementById('sortForm').submit()">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga
                                Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga
                                Tertinggi</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Products -->
            <div class="col-lg-9">
                @if($activeCategory)
                    <div class="mb-4">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('products.index') }}"
                                        class="text-decoration-none text-secondary">Semua Produk</a></li>
                                <li class="breadcrumb-item active text-primary fw-semibold">{{ $activeCategory->nama }}</li>
                            </ol>
                        </nav>
                    </div>
                @endif

                @if(request('search'))
                    <p class="text-secondary mb-4">Hasil pencarian untuk: <span
                            class="text-primary fw-semibold">"{{ request('search') }}"</span> ({{ $products->total() }}
                        produk)</p>
                @endif

                <div class="row g-4">
                    @forelse($products as $product)
                        <div class="col-6 col-md-4">
                            <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                                <div class="card h-100">
                                    @if($product->images->isNotEmpty())
                                        <img src="{{ Storage::url($product->images->first()->image_path) }}"
                                            class="card-img-top" alt="">
                                    @else
                                        <div class="card-img-top d-flex align-items-center justify-content-center"
                                            style="background: rgba(102, 126, 234, 0.1);">
                                            <i class="bi bi-image fs-1 text-secondary"></i>
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <div class="mb-2">
                                            @foreach($product->categories->take(1) as $cat)
                                                <span class="badge badge-category small">{{ $cat->nama }}</span>
                                            @endforeach
                                        </div>
                                        <h6 class="text-dark mb-1">{{ Str::limit($product->nama, 35) }}</h6>
                                        <small class="text-secondary d-block mb-2">{{ $product->umkm->nama_usaha }}</small>
                                        <div class="price">{{ $product->formatted_harga }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary"></i>
                            <p class="text-secondary mt-3">Tidak ada produk ditemukan</p>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Reset Filter</a>
                        </div>
                    @endforelse
                </div>

                @if($products->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>