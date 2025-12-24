@extends('layouts.owner')

@section('title', 'UMKM Saya')

@section('owner-content')
<div class="page-header">
    <h1><i class="bi bi-shop me-2"></i>UMKM Saya</h1>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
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
                <span class="{{ $umkm->is_active ? 'badge-active' : 'badge-inactive' }}">
                    {{ $umkm->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
                
                <div class="mt-3">
                    <a href="{{ route('owner.umkm.edit') }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Edit Profil
                    </a>
                </div>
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
                    <small class="text-muted"><i class="bi bi-info-circle me-2"></i>Deskripsi</small>
                    <div>{{ $umkm->deskripsi }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-seam me-2"></i>Produk Saya ({{ $umkm->products->count() }})</span>
                <a href="{{ route('owner.products.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                </a>
            </div>
            <div class="card-body">
                @if($umkm->products->count() > 0)
                <div class="row g-3">
                    @foreach($umkm->products as $product)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('owner.products.edit', $product) }}" class="text-decoration-none">
                            <div class="product-card">
                                @if($product->primary_image_url)
                                    <img src="{{ $product->primary_image_url }}" alt="{{ $product->nama }}" class="product-image">
                                @else
                                    <div class="product-image d-flex align-items-center justify-content-center" style="background: #f0f0f0;">
                                        <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                @endif
                                <div class="product-info">
                                    <h6 class="product-name text-truncate">{{ $product->nama }}</h6>
                                    <div class="product-price">{{ $product->formatted_price }}</div>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small class="text-muted">Stok: {{ $product->stok }}</small>
                                        <span class="{{ $product->is_active ? 'badge-active' : 'badge-inactive' }}" style="font-size: 0.7rem;">
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-box-seam"></i>
                    <h4>Belum Ada Produk</h4>
                    <p>Tambahkan produk untuk mulai mempromosikan usaha Anda</p>
                    <a href="{{ route('owner.products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Produk Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
