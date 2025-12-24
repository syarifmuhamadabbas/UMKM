<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'UMKM Lokal') }} - Produk Lokal Indonesia</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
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
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-box .number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--text-primary);
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            color: var(--text-primary);
        }

        .price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }

        .badge-category {
            background: rgba(102, 126, 234, 0.12);
            color: var(--primary);
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            color: white;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
        }

        .umkm-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .umkm-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.15);
        }

        .umkm-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
        }

        .footer {
            background: #fff;
            padding: 3rem 0;
            margin-top: 4rem;
            border-top: 1px solid var(--border-color);
        }

        .nav-link {
            color: var(--text-secondary);
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .text-secondary {
            color: var(--text-secondary) !important;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fs-4" href="{{ route('home') }}"><i class="bi bi-shop me-2"></i>UMKM Lokal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                </ul>
                <div class="d-flex gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="mb-4">Temukan Produk Lokal Terbaik dari UMKM Indonesia</h1>
                    <p class="lead mb-4" style="opacity: 0.9;">Platform yang mempertemukan Anda dengan produk-produk
                        berkualitas dari usaha mikro, kecil, dan menengah di seluruh Indonesia.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('products.index') }}" class="btn btn-light text-primary fw-semibold px-4"><i
                                class="bi bi-search me-2"></i>Jelajahi Produk</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4">Daftarkan UMKM Anda</a>
                    </div>
                </div>
                <div class="col-lg-5 mt-5 mt-lg-0">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="number">{{ $stats['total_umkm'] }}</div>
                                <div style="opacity: 0.9;">UMKM Terdaftar</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="number">{{ $stats['total_products'] }}</div>
                                <div style="opacity: 0.9;">Produk</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="stat-box">
                                <div class="number">{{ $stats['total_categories'] }}</div>
                                <div style="opacity: 0.9;">Kategori Produk</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Kategori Populer</h2>
            <div class="row g-3">
                @foreach($categories as $category)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                            class="text-decoration-none">
                            <div class="umkm-card">
                                <i class="bi bi-tag fs-2 text-primary mb-2"></i>
                                <h6 class="mb-1 text-dark">{{ $category->nama }}</h6>
                                <small class="text-secondary">{{ $category->products_count }} produk</small>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5" style="background: #fff;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Produk Terbaru</h2>
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua <i
                        class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                @foreach($featuredProducts as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                            <div class="card h-100">
                                @if($product->images->isNotEmpty())
                                    <img src="{{ Storage::url($product->images->first()->image_path) }}" class="card-img-top"
                                        alt="{{ $product->nama }}">
                                @else
                                    <div class="card-img-top d-flex align-items-center justify-content-center"
                                        style="background: rgba(102, 126, 234, 0.1);">
                                        <i class="bi bi-image fs-1 text-secondary"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <div class="mb-2">
                                        @foreach($product->categories->take(1) as $cat)
                                            <span class="badge badge-category">{{ $cat->nama }}</span>
                                        @endforeach
                                    </div>
                                    <h6 class="card-title mb-1">{{ Str::limit($product->nama, 30) }}</h6>
                                    <small class="text-secondary d-block mb-2">{{ $product->umkm->nama_usaha }}</small>
                                    <div class="price">{{ $product->formatted_harga }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- UMKM -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">UMKM Unggulan</h2>
            <div class="row g-4">
                @foreach($umkms as $umkm)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('umkm.public.show', $umkm) }}" class="text-decoration-none">
                            <div class="umkm-card">
                                @if($umkm->logo)
                                    <img src="{{ Storage::url($umkm->logo) }}" alt="" class="umkm-logo">
                                @else
                                    <div class="umkm-logo mx-auto d-flex align-items-center justify-content-center"
                                        style="background: rgba(102, 126, 234, 0.1);">
                                        <i class="bi bi-building text-primary"></i>
                                    </div>
                                @endif
                                <h6 class="text-dark mb-1">{{ Str::limit($umkm->nama_usaha, 20) }}</h6>
                                <small class="text-secondary">{{ $umkm->products_count }} produk</small>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3"><i class="bi bi-shop me-2 text-primary"></i>UMKM Lokal</h5>
                    <p class="text-secondary">Platform untuk membantu promosi dan pendataan UMKM serta produk lokal
                        Indonesia.</p>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6 class="mb-3">Navigasi</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}"
                                class="text-secondary text-decoration-none">Produk</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6 class="mb-3">Akun</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('login') }}" class="text-secondary text-decoration-none">Masuk</a></li>
                        <li><a href="{{ route('register') }}" class="text-secondary text-decoration-none">Daftar</a>
                        </li>
                    </ul>
                </div>
            </div>
            <hr>
            <p class="text-secondary text-center mb-0">&copy; {{ date('Y') }} UMKM Lokal. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>