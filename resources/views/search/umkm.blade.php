@extends('layouts.app')

@section('title', $umkm->nama_usaha)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item active">{{ $umkm->nama_usaha }}</li>
        </ol>
    </nav>
    
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 90px;">
                <div class="card-body text-center">
                    @if($umkm->logo_url)
                        <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" 
                             class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 120px; height: 120px; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%);">
                            <i class="bi bi-shop text-white" style="font-size: 3rem;"></i>
                        </div>
                    @endif
                    <h4>{{ $umkm->nama_usaha }}</h4>
                </div>
                <div class="card-body border-top">
                    <div class="mb-3">
                        <small class="text-muted"><i class="bi bi-geo-alt me-2"></i>Alamat</small>
                        <div>{{ $umkm->alamat }}</div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted"><i class="bi bi-telephone me-2"></i>Telepon</small>
                        <div>{{ $umkm->telepon }}</div>
                    </div>
                    @if($umkm->email)
                    <div class="mb-3">
                        <small class="text-muted"><i class="bi bi-envelope me-2"></i>Email</small>
                        <div>{{ $umkm->email }}</div>
                    </div>
                    @endif
                    @if($umkm->deskripsi)
                    <div>
                        <small class="text-muted"><i class="bi bi-info-circle me-2"></i>Tentang</small>
                        <div>{{ $umkm->deskripsi }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Produk ({{ $umkm->products->count() }})</h4>
            </div>
            
            @if($umkm->products->count() > 0)
            <div class="row g-4">
                @foreach($umkm->products as $product)
                <div class="col-6 col-md-4">
                    <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                        <div class="product-card h-100">
                            @if($product->primary_image_url)
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->nama }}" class="product-image">
                            @else
                                <div class="product-image d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #FCE4EC 0%, #E3F2FD 100%);">
                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                </div>
                            @endif
                            <div class="product-info">
                                <h6 class="product-name text-truncate">{{ $product->nama }}</h6>
                                <div class="product-price">{{ $product->formatted_price }}</div>
                                @if($product->categories->count() > 0)
                                <div class="mt-2">
                                    @foreach($product->categories->take(2) as $category)
                                        <span class="badge bg-light text-dark" style="font-size: 0.7rem;">{{ $category->nama }}</span>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <i class="bi bi-box-seam"></i>
                        <h4>Belum Ada Produk</h4>
                        <p>UMKM ini belum memiliki produk yang ditampilkan</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
