@extends('layouts.umkm')

@section('title', 'Produk Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Produk Saya</h4>
        <a href="{{ route('umkm.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Tambah
            Produk</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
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
                                                class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                        @endif
                                        {{ $product->nama }}
                                    </div>
                                </td>
                                <td>
                                    @foreach($product->categories->take(2) as $cat)
                                        <span class="badge bg-secondary">{{ $cat->nama }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $product->formatted_harga }}</td>
                                <td>{{ $product->stok }}</td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge"
                                            style="background: rgba(72, 187, 120, 0.2); color: #48bb78;">Aktif</span>
                                    @else
                                        <span class="badge"
                                            style="background: rgba(245, 101, 101, 0.2); color: #f56565;">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('umkm.products.edit', $product) }}" class="btn btn-outline-light"><i
                                                class="bi bi-pencil"></i></a>
                                        <form action="{{ route('umkm.products.destroy', $product) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin?')">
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
                                <td colspan="7" class="text-center py-5 text-secondary">Belum ada produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($products->hasPages())
            <div class="card-footer">{{ $products->links() }}</div>
        @endif
    </div>
@endsection