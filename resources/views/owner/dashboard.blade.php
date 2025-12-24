@extends('layouts.owner')

@section('title', 'Dashboard')

@section('owner-content')
<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
</div>

@if(!$umkm)
<div class="card">
    <div class="card-body text-center py-5">
        <div class="mb-4">
            <i class="bi bi-shop" style="font-size: 5rem; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;"></i>
        </div>
        <h3>Anda Belum Memiliki UMKM</h3>
        <p class="text-muted mb-4">Daftarkan UMKM Anda untuk mulai menambahkan produk dan mempromosikan usaha.</p>
        <a href="{{ route('owner.umkm.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-lg me-2"></i>Daftarkan UMKM Sekarang
        </a>
    </div>
</div>
@else
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon pink me-3">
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
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['active_products'] }}</div>
                    <div class="stat-label">Produk Aktif</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon blue me-3">
                    <i class="bi bi-archive"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['total_stok'] }}</div>
                    <div class="stat-label">Total Stok</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon orange me-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['low_stock'] }}</div>
                    <div class="stat-label">Stok Rendah</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-shop me-2"></i>UMKM Saya
            </div>
            <div class="card-body text-center">
                @if($umkm->logo_url)
                    <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" 
                         class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 100px; height: 100px; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%);">
                        <i class="bi bi-shop text-white" style="font-size: 2.5rem;"></i>
                    </div>
                @endif
                <h5>{{ $umkm->nama_usaha }}</h5>
                <p class="text-muted small">{{ Str::limit($umkm->alamat, 50) }}</p>
                <a href="{{ route('owner.umkm.edit') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit Profil
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-seam me-2"></i>Produk Terbaru</span>
                <a href="{{ route('owner.products.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if($recentProducts->count() > 0)
                <div class="row g-3">
                    @foreach($recentProducts as $product)
                    <div class="col-md-4">
                        <div class="product-card">
                            @if($product->primary_image_url)
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->nama }}" class="product-image" style="height: 120px;">
                            @else
                                <div class="d-flex align-items-center justify-content-center" style="height: 120px; background: #f0f0f0;">
                                    <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                </div>
                            @endif
                            <div class="product-info p-2">
                                <h6 class="product-name text-truncate mb-1" style="font-size: 0.85rem;">{{ $product->nama }}</h6>
                                <div class="product-price" style="font-size: 0.9rem;">{{ $product->formatted_price }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-box-seam text-muted" style="font-size: 2rem;"></i>
                    <p class="text-muted mt-2 mb-0">Belum ada produk</p>
                    <a href="{{ route('owner.products.create') }}" class="btn btn-primary btn-sm mt-2">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection
