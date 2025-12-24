@extends('layouts.admin')

@section('title', 'Manajemen UMKM')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Daftar UMKM</h4>
            <p class="text-secondary mb-0">Kelola data UMKM yang terdaftar</p>
        </div>
        <a href="{{ route('admin.umkms.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Tambah UMKM
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i
                                class="bi bi-search text-secondary"></i></span>
                        <input type="text" name="search" class="form-control border-start-0"
                            placeholder="Cari nama usaha, alamat, atau kontak..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-3">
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
                            <th>Nama Usaha</th>
                            <th>Pemilik</th>
                            <th>Kontak</th>
                            <th>Produk</th>
                            <th>Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($umkms as $index => $umkm)
                            <tr>
                                <td>{{ $umkms->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($umkm->logo)
                                            <img src="{{ Storage::url($umkm->logo) }}" alt="" class="rounded"
                                                style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px; background: rgba(102, 126, 234, 0.2);">
                                                <i class="bi bi-building text-primary"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-medium">{{ $umkm->nama_usaha }}</div>
                                            <small class="text-secondary">{{ Str::limit($umkm->alamat, 40) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $umkm->user->name }}</td>
                                <td>{{ $umkm->kontak }}</td>
                                <td><span
                                        class="badge bg-secondary">{{ $umkm->products_count ?? $umkm->products->count() }}</span>
                                </td>
                                <td>
                                    @if($umkm->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.umkms.show', $umkm) }}" class="btn btn-outline-light"
                                            title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.umkms.edit', $umkm) }}" class="btn btn-outline-light"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.umkms.destroy', $umkm) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus UMKM ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                                    <p class="text-secondary mt-2 mb-0">Belum ada data UMKM</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($umkms->hasPages())
            <div class="card-footer border-top-0">
                {{ $umkms->links() }}
            </div>
        @endif
    </div>
@endsection