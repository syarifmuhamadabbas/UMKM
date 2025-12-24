@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}"
                        class="text-decoration-none">Produk</a></li>
                <li class="breadcrumb-item active text-secondary">{{ $product->nama }}</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-body">
                    @if($product->images->isNotEmpty())
                        <img src="{{ Storage::url($product->images->where('is_primary', true)->first()?->image_path ?? $product->images->first()->image_path) }}"
                            alt="" class="rounded w-100 mb-3" style="max-height: 300px; object-fit: cover;">
                        @if($product->images->count() > 1)
                            <div class="row g-2">
                                @foreach($product->images as $image)
                                    <div class="col-3">
                                        <img src="{{ Storage::url($image->image_path) }}" alt="" class="rounded w-100"
                                            style="height: 60px; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="rounded d-flex align-items-center justify-content-center"
                            style="height: 200px; background: rgba(102, 126, 234, 0.2);">
                            <i class="bi bi-image fs-1 text-secondary"></i>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">{{ $product->nama }}</h6>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary"><i
                                class="bi bi-pencil me-1"></i>Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-2 mb-3">
                        @if($product->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                        @foreach($product->categories as $cat)
                            <span class="badge bg-secondary">{{ $cat->nama }}</span>
                        @endforeach
                    </div>

                    <h3 class="mb-3" style="color: #667eea;">{{ $product->formatted_harga }}</h3>

                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-secondary d-block">Stok</small>
                            <span class="fw-medium">{{ $product->stok }} unit</span>
                        </div>
                        <div class="col-6">
                            <small class="text-secondary d-block">UMKM</small>
                            <a href="{{ route('admin.umkms.show', $product->umkm) }}"
                                class="text-decoration-none">{{ $product->umkm->nama_usaha }}</a>
                        </div>
                    </div>

                    <div>
                        <small class="text-secondary d-block mb-1">Deskripsi</small>
                        <p class="mb-0">{{ $product->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection