@extends('layouts.umkm')

@section('title', 'Edit Produk')

@section('content')
    <form action="{{ route('umkm.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Informasi Produk</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $product->nama) }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="4"
                                class="form-control">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga" class="form-control"
                                    value="{{ old('harga', $product->harga) }}" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stok" class="form-control"
                                    value="{{ old('stok', $product->stok) }}" min="0" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Foto Produk</h6>
                    </div>
                    <div class="card-body">
                        @if($product->images->isNotEmpty())
                            <div class="row g-2 mb-3">
                                @foreach($product->images as $image)
                                    <div class="col-4 col-md-3">
                                        <div class="position-relative">
                                            <img src="{{ Storage::url($image->image_path) }}" alt="" class="rounded w-100"
                                                style="height: 80px; object-fit: cover;">
                                            @if($image->is_primary)<span
                                            class="position-absolute top-0 start-0 badge bg-primary m-1">Utama</span>@endif
                                            <div class="position-absolute bottom-0 start-0 end-0 p-1 d-flex gap-1">
                                                <input type="radio" name="primary_image" value="{{ $image->id }}"
                                                    class="form-check-input" {{ $image->is_primary ? 'checked' : '' }}>
                                                <input type="checkbox" name="delete_images[]" value="{{ $image->id }}"
                                                    class="form-check-input bg-danger border-danger">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-secondary d-block mb-3">Radio: foto utama. Checkbox merah: hapus.</small>
                        @endif
                        <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                        <small class="text-secondary">Tambah foto baru (opsional)</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Kategori</h6>
                    </div>
                    <div class="card-body">
                        @foreach($categories as $category)
                            <div class="form-check mb-2">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-check-input"
                                    id="cat{{ $category->id }}" {{ in_array($category->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <label class="form-check-label" for="cat{{ $category->id }}">{{ $category->nama }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">Produk Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Update Produk</button>
                    <a href="{{ route('umkm.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection