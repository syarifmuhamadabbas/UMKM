@extends('layouts.admin')

@section('title', 'Tambah UMKM')

@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.umkms.index') }}" class="text-decoration-none">UMKM</a>
                </li>
                <li class="breadcrumb-item active text-secondary">Tambah UMKM</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Form Tambah UMKM</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.umkms.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <h6 class="text-secondary mb-3">Pilih atau Buat Pemilik</h6>

                            <div class="mb-3">
                                <label class="form-label">Pilih Pemilik yang Sudah Ada</label>
                                <select name="user_id" class="form-select" id="existingUser">
                                    <option value="">-- Buat Pemilik Baru --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="newUserFields" class="border rounded p-3" style="background: rgba(255,255,255,0.02);">
                                <h6 class="mb-3">Data Pemilik Baru</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nama Pemilik</label>
                                        <input type="text" name="new_user_name"
                                            class="form-control @error('new_user_name') is-invalid @enderror"
                                            value="{{ old('new_user_name') }}">
                                        @error('new_user_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="new_user_email"
                                            class="form-control @error('new_user_email') is-invalid @enderror"
                                            value="{{ old('new_user_email') }}">
                                        @error('new_user_email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="new_user_password"
                                            class="form-control @error('new_user_password') is-invalid @enderror">
                                        @error('new_user_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="text-secondary mb-3">Data UMKM</h6>

                        <div class="mb-3">
                            <label class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                            <input type="text" name="nama_usaha"
                                class="form-control @error('nama_usaha') is-invalid @enderror"
                                value="{{ old('nama_usaha') }}" required>
                            @error('nama_usaha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror"
                                required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kontak <span class="text-danger">*</span></label>
                            <input type="text" name="kontak" class="form-control @error('kontak') is-invalid @enderror"
                                value="{{ old('kontak') }}" placeholder="No. HP / WhatsApp" required>
                            @error('kontak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Usaha</label>
                            <textarea name="deskripsi" rows="4"
                                class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Logo</label>
                            <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
                                accept="image/*">
                            <small class="text-secondary">Format: JPG, PNG, GIF. Maks: 2MB</small>
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">UMKM Aktif</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Simpan UMKM
                            </button>
                            <a href="{{ route('admin.umkms.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('existingUser').addEventListener('change', function () {
                document.getElementById('newUserFields').style.display = this.value ? 'none' : 'block';
            });
            // Initialize
            if (document.getElementById('existingUser').value) {
                document.getElementById('newUserFields').style.display = 'none';
            }
        </script>
    @endpush
@endsection