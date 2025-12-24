@extends('layouts.umkm')

@section('title', 'Dashboard')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-secondary mb-1">Total Produk</p>
                        <h3 class="value mb-0">{{ $stats['total_products'] }}</h3>
                    </div>
                    <div class="rounded p-2" style="background: rgba(72, 187, 120, 0.2);">
                        <i class="bi bi-box-seam fs-4" style="color: #48bb78;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-secondary mb-1">Produk Aktif</p>
                        <h3 class="value mb-0">{{ $stats['active_products'] }}</h3>
                    </div>
                    <div class="rounded p-2" style="background: rgba(102, 126, 234, 0.2);">
                        <i class="bi bi-check-circle fs-4" style="color: #667eea;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center">
                <p class="text-secondary mb-2">Status UMKM</p>
                @if($umkm->is_active)
                    <span class="badge fs-6" style="background: rgba(72, 187, 120, 0.2); color: #48bb78;">Aktif</span>
                @else
                    <span class="badge fs-6" style="background: rgba(245, 101, 101, 0.2); color: #f56565;">Nonaktif</span>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Profil UMKM</h6>
                </div>
                <div class="card-body text-center">
                    @if($umkm->logo)
                        <img src="{{ Storage::url($umkm->logo) }}" alt="" class="rounded mb-3"
                            style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="mx-auto rounded d-flex align-items-center justify-content-center mb-3"
                            style="width: 100px; height: 100px; background: rgba(72, 187, 120, 0.2);">
                            <i class="bi bi-building fs-1" style="color: #48bb78;"></i>
                        </div>
                    @endif
                    <h5 class="mb-1">{{ $umkm->nama_usaha }}</h5>
                    <p class="text-secondary small mb-3">{{ $umkm->alamat }}</p>
                    <a href="{{ route('umkm.profile.edit') }}" class="btn btn-sm btn-primary">Edit Profil</a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Produk Terbaru</h6>
                    <a href="{{ route('umkm.products.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProducts as $product)
                                    <tr>
                                        <td>{{ $product->nama }}</td>
                                        <td>{{ $product->formatted_harga }}</td>
                                        <td>{{ $product->stok }}</td>
                                        <td>
                                            <a href="{{ route('umkm.products.edit', $product) }}"
                                                class="btn btn-sm btn-outline-light">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-secondary">Belum ada produk</td>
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