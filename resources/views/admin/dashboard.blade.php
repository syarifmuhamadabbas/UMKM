@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-secondary mb-1">Total UMKM</p>
                        <h3 class="value mb-0">{{ $stats['total_umkm'] }}</h3>
                    </div>
                    <div class="icon" style="background: rgba(102, 126, 234, 0.2);">
                        <i class="bi bi-building" style="color: #667eea;"></i>
                    </div>
                </div>
                <small class="text-success"><i class="bi bi-arrow-up"></i> {{ $stats['active_umkm'] }} aktif</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-secondary mb-1">Total Produk</p>
                        <h3 class="value mb-0">{{ $stats['total_products'] }}</h3>
                    </div>
                    <div class="icon" style="background: rgba(72, 187, 120, 0.2);">
                        <i class="bi bi-box-seam" style="color: #48bb78;"></i>
                    </div>
                </div>
                <small class="text-success"><i class="bi bi-arrow-up"></i> {{ $stats['active_products'] }} aktif</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-secondary mb-1">Kategori</p>
                        <h3 class="value mb-0">{{ $stats['total_categories'] }}</h3>
                    </div>
                    <div class="icon" style="background: rgba(237, 137, 54, 0.2);">
                        <i class="bi bi-tags" style="color: #ed8936;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-secondary mb-1">Pengguna</p>
                        <h3 class="value mb-0">{{ $stats['total_users'] }}</h3>
                    </div>
                    <div class="icon" style="background: rgba(159, 122, 234, 0.2);">
                        <i class="bi bi-people" style="color: #9f7aea;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Produk per Kategori</h6>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Distribusi Kategori</h6>
                </div>
                <div class="card-body">
                    <canvas id="pieChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-building me-2"></i>UMKM Terbaru</h6>
                    <a href="{{ route('admin.umkms.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Usaha</th>
                                    <th>Pemilik</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentUmkms as $umkm)
                                    <tr>
                                        <td>{{ $umkm->nama_usaha }}</td>
                                        <td>{{ $umkm->user->name }}</td>
                                        <td>
                                            @if($umkm->is_active)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-danger">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-secondary">Belum ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-box-seam me-2"></i>Produk Terbaru</h6>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>UMKM</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProducts as $product)
                                    <tr>
                                        <td>{{ $product->nama }}</td>
                                        <td>{{ $product->umkm->nama_usaha }}</td>
                                        <td>{{ $product->formatted_harga }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-secondary">Belum ada data</td>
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

@push('scripts')
    <script>
        // Category Bar Chart
        const categoryLabels = @json($categoryData->pluck('nama'));
        const categoryValues = @json($categoryData->pluck('products_count'));

        new Chart(document.getElementById('categoryChart'), {
            type: 'bar',
            data: {
                labels: categoryLabels,
                datasets: [{
                    label: 'Jumlah Produk',
                    data: categoryValues,
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255,255,255,0.05)'
                        },
                        ticks: {
                            color: '#a0aec0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#a0aec0'
                        }
                    }
                }
            }
        });

        // Pie Chart
        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryValues,
                    backgroundColor: [
                        '#667eea',
                        '#48bb78',
                        '#ed8936',
                        '#9f7aea',
                        '#f56565',
                        '#38b2ac'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#a0aec0',
                            padding: 15
                        }
                    }
                }
            }
        });
    </script>
@endpush