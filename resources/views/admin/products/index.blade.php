@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Daftar Produk</h4>
            <p class="text-secondary mb-0">Kelola produk dari seluruh UMKM</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Tambah Produk
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama produk..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="umkm" class="form-select">
                        <option value="">Semua UMKM</option>
                        @foreach($umkms as $u)
                            <option value="{{ $u->id }}" {{ request('umkm') == $u->id ? 'selected' : '' }}>{{ $u->nama_usaha }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter me-2"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Produk</th>
                            <th>UMKM</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                            <tr>
                                <td>{{ $products->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($product->images->isNotEmpty())
                                            <img src="{{ Storage::url($product->images->first()->image_path) }}" alt=""
                                                class="rounded" style="width: 45px; height: 45px; object-fit: cover;">
                                        @else
                                            <div class="rounded d-flex align-items-center justify-content-center"
                                                style="width: 45px; height: 45px; background: rgba(102, 126, 234, 0.2);">
                                                <i class="bi bi-image text-secondary"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-medium">{{ $product->nama }}</div>
                                            <small class="text-secondary">{{ Str::limit($product->deskripsi, 30) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->umkm->nama_usaha }}</td>
                                <td>
                                    @foreach($product->categories->take(2) as $cat)
                                        <span class="badge bg-secondary">{{ $cat->nama }}</span>
                                    @endforeach
                                    @if($product->categories->count() > 2)
                                        <span class="badge bg-secondary">+{{ $product->categories->count() - 2 }}</span>
                                    @endif
                                </td>
                                <td>{{ $product->formatted_harga }}</td>
                                <td>{{ $product->stok }}</td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline-light"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-light"><i
                                                class="bi bi-pencil"></i></a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger"><i
                                                    class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                                    <p class="text-secondary mt-2 mb-0">Belum ada data produk</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($products->hasPages())
            <div class="card-footer">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection