<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $umkm->nama_usaha }} - {{ config('app.name', 'UMKM Lokal') }}</title>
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

        .hero-umkm {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem 0;
            margin-bottom: 3rem;
            color: white;
        }

        .umkm-logo {
            width: 120px;
            height: 120px;
            border-radius: 16px;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.3);
            background: #fff;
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
            height: 180px;
            object-fit: cover;
        }

        .price {
            font-weight: 700;
            color: var(--primary);
        }

        .btn-whatsapp {
            background: #25d366;
            border: none;
            color: white;
        }

        .btn-whatsapp:hover {
            background: #20b858;
            color: white;
        }

        .nav-link {
            color: var(--text-secondary);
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

        .btn-outline-primary {
            border-color: white;
            color: white;
        }

        .btn-outline-primary:hover {
            background: white;
            color: var(--primary);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-shop me-2"></i>UMKM Lokal</a>
            <div class="d-flex gap-2">
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm"
                    style="border-color: var(--primary); color: var(--primary);">Semua Produk</a>
            </div>
        </div>
    </nav>

    <section class="hero-umkm">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-auto">
                    @if($umkm->logo)
                        <img src="{{ Storage::url($umkm->logo) }}" alt="" class="umkm-logo">
                    @else
                        <div class="umkm-logo d-flex align-items-center justify-content-center"
                            style="background: rgba(255,255,255,0.9);">
                            <i class="bi bi-building fs-1 text-primary"></i>
                        </div>
                    @endif
                </div>
                <div class="col">
                    <h1 class="mb-2">{{ $umkm->nama_usaha }}</h1>
                    <p class="mb-3" style="opacity: 0.9;"><i class="bi bi-geo-alt me-2"></i>{{ $umkm->alamat }}</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->kontak) }}" target="_blank"
                        class="btn btn-whatsapp">
                        <i class="bi bi-whatsapp me-2"></i>{{ $umkm->kontak }}
                    </a>
                </div>
            </div>
            @if($umkm->deskripsi)
                <div class="row mt-4">
                    <div class="col-lg-8">
                        <p class="mb-0" style="opacity: 0.9;">{{ $umkm->deskripsi }}</p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <div class="container pb-5">
        <h4 class="mb-4">Produk dari {{ $umkm->nama_usaha }} ({{ $products->total() }})</h4>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                        <div class="card h-100">
                            @if($product->images->isNotEmpty())
                                <img src="{{ Storage::url($product->images->first()->image_path) }}" class="card-img-top"
                                    alt="">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center"
                                    style="background: rgba(102, 126, 234, 0.1);">
                                    <i class="bi bi-image fs-1 text-secondary"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h6 class="text-dark mb-1">{{ Str::limit($product->nama, 30) }}</h6>
                                <div class="price">{{ $product->formatted_harga }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                    <p class="text-secondary mt-3">Belum ada produk dari UMKM ini</p>
                </div>
            @endforelse
        </div>

        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>