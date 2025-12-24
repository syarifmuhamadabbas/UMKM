@extends('layouts.umkm')

@section('title', 'Edit Profil UMKM')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Edit Profil UMKM</h6>
                </div>
                <div class="card-body">
                    @if(!$umkm)
                        <div class="text-center py-5">
                            <i class="bi bi-building fs-1 text-secondary"></i>
                            <p class="text-secondary mt-2">Anda belum memiliki UMKM</p>
                            <a href="{{ route('umkm.profile.create') }}" class="btn btn-primary">Buat Profil UMKM</a>
                        </div>
                    @else
                        <form action="{{ route('umkm.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                                <input type="text" name="nama_usaha"
                                    class="form-control @error('nama_usaha') is-invalid @enderror"
                                    value="{{ old('nama_usaha', $umkm->nama_usaha) }}" required>
                                @error('nama_usaha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror"
                                    required>{{ old('alamat', $umkm->alamat) }}</textarea>
                                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kontak (No. HP/WA) <span class="text-danger">*</span></label>
                                <input type="text" name="kontak" class="form-control @error('kontak') is-invalid @enderror"
                                    value="{{ old('kontak', $umkm->kontak) }}" required>
                                @error('kontak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Usaha</label>
                                <textarea name="deskripsi" rows="4"
                                    class="form-control">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Logo UMKM</label>
                                @if($umkm->logo)
                                    <div class="mb-2">
                                        <img src="{{ Storage::url($umkm->logo) }}" alt="" class="rounded" style="height: 80px;">
                                    </div>
                                @endif
                                <input type="file" name="logo" class="form-control" accept="image/*">
                                <small class="text-secondary">Kosongkan jika tidak ingin mengubah logo</small>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Update
                                Profil</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection