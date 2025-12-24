@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('admin-content')
<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon pink me-3">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['total_umkm'] }}</div>
                    <div class="stat-label">Total UMKM</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon blue me-3">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['total_products'] }}</div>
                    <div class="stat-label">Total Produk</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon green me-3">
                    <i class="bi bi-tags"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['total_categories'] }}</div>
                    <div class="stat-label">Kategori</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon orange me-3">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['total_users'] }}</div>
                    <div class="stat-label">Pemilik UMKM</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart me-2"></i>Produk per Kategori</span>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning me-2"></i>Status Cepat
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>UMKM Aktif</span>
                    <span class="badge-active">{{ $stats['active_umkm'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Produk Aktif</span>
                    <span class="badge-active">{{ $stats['active_products'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>UMKM Nonaktif</span>
                    <span class="badge-inactive">{{ $stats['total_umkm'] - $stats['active_umkm'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span>Produk Nonaktif</span>
                    <span class="badge-inactive">{{ $stats['total_products'] - $stats['active_products'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <!-- Recent UMKM -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-shop me-2"></i>UMKM Terbaru</span>
                <a href="{{ route('admin.umkm.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @forelse($recentUmkms as $umkm)
                <div class="d-flex align-items-center mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                    <div class="me-3">
                        @if($umkm->logo_url)
                            <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" 
                                 class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 45px; height: 45px; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%);">
                                <i class="bi bi-shop text-white"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">{{ $umkm->nama_usaha }}</h6>
                        <small class="text-muted">{{ $umkm->user->name }}</small>
                    </div>
                    <span class="{{ $umkm->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $umkm->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                    <p class="mt-2 mb-0">Belum ada UMKM</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Recent Products -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-seam me-2"></i>Produk Terbaru</span>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @forelse($recentProducts as $product)
                <div class="d-flex align-items-center mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                    <div class="me-3">
                        @if($product->primary_image_url)
                            <img src="{{ $product->primary_image_url }}" alt="{{ $product->nama }}" 
                                 class="rounded" style="width: 45px; height: 45px; object-fit: cover;">
                        @else
                            <div class="rounded d-flex align-items-center justify-content-center" 
                                 style="width: 45px; height: 45px; background: #f0f0f0;">
                                <i class="bi bi-image text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">{{ Str::limit($product->nama, 25) }}</h6>
                        <small class="text-muted">{{ $product->umkm->nama_usaha }}</small>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold" style="color: #E91E63;">{{ $product->formatted_price }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                    <p class="mt-2 mb-0">Belum ada produk</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($productsByCategory->pluck('nama')) !!},
            datasets: [{
                data: {!! json_encode($productsByCategory->pluck('products_count')) !!},
                backgroundColor: [
                    '#E91E63',
                    '#2196F3',
                    '#4CAF50',
                    '#FF9800',
                    '#9C27B0',
                    '#00BCD4'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
});
</script>
@endpush
