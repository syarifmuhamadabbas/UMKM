@extends('layouts.umkm')

@section('title', 'Tambah Produk')

@section('content')
    <form action="{{ route('umkm.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Informasi Produk</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama') }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga" class="form-control" value="{{ old('harga', 0) }}" min="0"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0"
                                    required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Foto Produk</h6>
                    </div>
                    <div class="card-body">
                        <input type="file" name="images[]" class="form-control @error('images') is-invalid @enderror"
                            multiple accept="image/*" required>
                        <small class="text-secondary">Upload minimal 1 foto. Maks: 2MB per foto.</small>
                        @error('images')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Kategori <span class="text-danger">*</span></h6>
                    </div>
                    <div class="card-body">
                        @error('categories')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
                        @foreach($categories as $category)
                            <div class="form-check mb-2">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-check-input"
                                    id="cat{{ $category->id }}" {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="cat{{ $category->id }}">{{ $category->nama }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">Produk Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Simpan Produk</button>
                    <a href="{{ route('umkm.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection