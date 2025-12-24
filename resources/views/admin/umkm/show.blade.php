@extends('layouts.admin')

@section('title', $umkm->nama_usaha)

@section('admin-content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.umkm.index') }}">UMKM</a></li>
                <li class="breadcrumb-item active">{{ $umkm->nama_usaha }}</li>
            </ol>
        </nav>
        <h1>{{ $umkm->nama_usaha }}</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <form action="{{ route('admin.umkm.destroy', $umkm) }}" method="POST" 
              onsubmit="return confirm('Yakin ingin menghapus UMKM ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-2"></i>Hapus
            </button>
        </form>
    </div>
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
            </div>
            <div class="card-body border-top">
                <div class="mb-3">
                    <small class="text-muted"><i class="bi bi-person me-2"></i>Pemilik</small>
                    <div>{{ $umkm->user->name }}</div>
                </div>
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
                <span><i class="bi bi-box-seam me-2"></i>Produk ({{ $umkm->products->count() }})</span>
            </div>
            <div class="card-body">
                @if($umkm->products->count() > 0)
                <div class="row g-3">
                    @foreach($umkm->products as $product)
                    <div class="col-md-6 col-lg-4">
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
                                <div class="d-flex gap-2 mt-2">
                                    @foreach($product->categories->take(2) as $category)
                                        <span class="badge bg-light text-dark">{{ $category->nama }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-box-seam"></i>
                    <h4>Belum Ada Produk</h4>
                    <p>UMKM ini belum memiliki produk</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
