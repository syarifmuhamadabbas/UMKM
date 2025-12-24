@extends('layouts.admin')

@section('title', 'Detail UMKM')

@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.umkms.index') }}" class="text-decoration-none">UMKM</a>
                </li>
                <li class="breadcrumb-item active text-secondary">{{ $umkm->nama_usaha }}</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($umkm->logo)
                        <img src="{{ Storage::url($umkm->logo) }}" alt="" class="rounded mb-3"
                            style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="mx-auto rounded d-flex align-items-center justify-content-center mb-3"
                            style="width: 120px; height: 120px; background: rgba(102, 126, 234, 0.2);">
                            <i class="bi bi-building fs-1 text-primary"></i>
                        </div>
                    @endif
                    <h5 class="mb-1">{{ $umkm->nama_usaha }}</h5>
                    <p class="text-secondary mb-3">{{ $umkm->user->name }}</p>
                    @if($umkm->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.umkms.edit', $umkm) }}" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-pencil me-2"></i>Edit UMKM
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Informasi Kontak</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-secondary d-block">Alamat</small>
                        <span>{{ $umkm->alamat }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-secondary d-block">Kontak</small>
                        <span>{{ $umkm->kontak }}</span>
                    </div>
                    <div>
                        <small class="text-secondary d-block">Email Pemilik</small>
                        <span>{{ $umkm->user->email }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Deskripsi</h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $umkm->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Produk ({{ $umkm->products->count() }})</h6>
                    <a href="{{ route('admin.products.create') }}?umkm={{ $umkm->id }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($umkm->products as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($product->images->isNotEmpty())
                                                    <img src="{{ Storage::url($product->images->first()->image_path) }}" alt=""
                                                        class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                                @else
                                                    <div class="rounded d-flex align-items-center justify-content-center"
                                                        style="width: 40px; height: 40px; background: rgba(102, 126, 234, 0.2);">
                                                        <i class="bi bi-image text-secondary"></i>
                                                    </div>
                                                @endif
                                                {{ $product->nama }}
                                            </div>
                                        </td>
                                        <td>
                                            @foreach($product->categories as $cat)
                                                <span class="badge bg-secondary">{{ $cat->nama }}</span>
                                            @endforeach
                                        </td>
                                        <td>{{ $product->formatted_harga }}</td>
                                        <td>{{ $product->stok }}</td>
                                        <td>
                                            <a href="{{ route('admin.products.edit', $product) }}"
                                                class="btn btn-sm btn-outline-light">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-secondary">Belum ada produk</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection