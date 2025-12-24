@extends('layouts.umkm')

@section('title', 'Buat Profil UMKM')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Lengkapi Data UMKM Anda</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('umkm.profile.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                            <input type="text" name="nama_usaha"
                                class="form-control @error('nama_usaha') is-invalid @enderror"
                                value="{{ old('nama_usaha') }}" required>
                            @error('nama_usaha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror"
                                required>{{ old('alamat') }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kontak (No. HP/WA) <span class="text-danger">*</span></label>
                            <input type="text" name="kontak" class="form-control @error('kontak') is-invalid @enderror"
                                value="{{ old('kontak') }}" required>
                            @error('kontak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Usaha</label>
                            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Logo UMKM</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Simpan
                            UMKM</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection