<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->nama }} - {{ config('app.name', 'UMKM Lokal') }}</title>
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
        }

        .main-image {
            border-radius: 16px;
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border: 1px solid var(--border-color);
        }

        .thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.2s;
            border: 2px solid transparent;
        }

        .thumb:hover,
        .thumb.active {
            opacity: 1;
            border-color: var(--primary);
        }

        .price {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
        }

        .badge-category {
            background: rgba(102, 126, 234, 0.12);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }

        .btn-whatsapp {
            background: #25d366;
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
        }

        .btn-whatsapp:hover {
            background: #20b858;
            color: white;
        }

        .related-card {
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
        }

        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .related-img {
            height: 150px;
            object-fit: cover;
            border-radius: 12px 12px 0 0;
        }

        .nav-link {
            color: var(--text-secondary);
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-shop me-2"></i>UMKM Lokal</a>
            <div class="d-flex gap-2">
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm"><i
                        class="bi bi-arrow-left me-2"></i>Kembali</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <!-- Images -->
            <div class="col-lg-6 mb-4">
                @if($product->images->isNotEmpty())
                    <img src="{{ Storage::url($product->images->where('is_primary', true)->first()?->image_path ?? $product->images->first()->image_path) }}"
                        class="main-image mb-3" id="mainImage" alt="">
                    @if($product->images->count() > 1)
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($product->images as $image)
                                <img src="{{ Storage::url($image->image_path) }}" class="thumb {{ $loop->first ? 'active' : '' }}"
                                    onclick="document.getElementById('mainImage').src=this.src; document.querySelectorAll('.thumb').forEach(t=>t.classList.remove('active')); this.classList.add('active');"
                                    alt="">
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="main-image d-flex align-items-center justify-content-center"
                        style="height: 400px; background: rgba(102, 126, 234, 0.1);">
                        <i class="bi bi-image fs-1 text-secondary"></i>
                    </div>
                @endif
            </div>

            <!-- Info -->
            <div class="col-lg-6">
                <div class="mb-3">
                    @foreach($product->categories as $cat)
                        <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                            class="badge badge-category text-decoration-none me-1">{{ $cat->nama }}</a>
                    @endforeach
                </div>

                <h1 class="mb-3">{{ $product->nama }}</h1>
                <div class="price mb-4">{{ $product->formatted_harga }}</div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <small class="text-secondary">Stok</small>
                                <div class="fw-medium">{{ $product->stok }} unit</div>
                            </div>
                            <div class="col-6 mb-3">
                                <small class="text-secondary">Status</small>
                                <div><span class="badge"
                                        style="background: rgba(72, 187, 120, 0.15); color: #22863a;">Tersedia</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="mb-3">UMKM</h6>
                        <div class="d-flex align-items-center gap-3">
                            @if($product->umkm->logo)
                                <img src="{{ Storage::url($product->umkm->logo) }}" alt="" class="rounded"
                                    style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <div class="rounded d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 60px; background: rgba(102, 126, 234, 0.1);">
                                    <i class="bi bi-building text-primary"></i>
                                </div>
                            @endif
                            <div>
                                <a href="{{ route('umkm.public.show', $product->umkm) }}"
                                    class="text-dark text-decoration-none fw-medium">{{ $product->umkm->nama_usaha }}</a>
                                <div class="text-secondary small">{{ $product->umkm->alamat }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->umkm->kontak) }}?text=Halo, saya tertarik dengan produk {{ $product->nama }}"
                    target="_blank" class="btn btn-whatsapp w-100 mb-3">
                    <i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp
                </a>
            </div>
        </div>

        <!-- Description -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4">Deskripsi Produk</h5>
                        <p class="text-secondary mb-0">
                            {{ $product->deskripsi ?: 'Tidak ada deskripsi untuk produk ini.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->isNotEmpty())
            <div class="mt-5">
                <h4 class="mb-4">Produk Terkait</h4>
                <div class="row g-4">
                    @foreach($relatedProducts as $related)
                        <div class="col-6 col-md-3">
                            <a href="{{ route('products.show', $related) }}" class="text-decoration-none">
                                <div class="card related-card h-100">
                                    @if($related->images->isNotEmpty())
                                        <img src="{{ Storage::url($related->images->first()->image_path) }}" class="related-img"
                                            alt="">
                                    @else
                                        <div class="related-img d-flex align-items-center justify-content-center"
                                            style="background: rgba(102, 126, 234, 0.1);">
                                            <i class="bi bi-image text-secondary"></i>
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <h6 class="text-dark mb-1">{{ Str::limit($related->nama, 25) }}</h6>
                                        <div style="color: var(--primary); font-weight: 600;">{{ $related->formatted_harga }}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>