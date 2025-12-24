@extends('layouts.admin')

@section('title', $product->nama)

@section('admin-content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Produk</a></li>
                <li class="breadcrumb-item active">{{ $product->nama }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                @if($product->images->count() > 0)
                <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($product->images as $index => $image)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ $image->url }}" class="d-block w-100 rounded" alt="{{ $product->nama }}"
                                 style="height: 400px; object-fit: cover;">
                        </div>
                        @endforeach
                    </div>
                    @if($product->images->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    @endif
                </div>
                @else
                <div class="d-flex align-items-center justify-content-center rounded" 
                     style="height: 400px; background: linear-gradient(135deg, #FCE4EC 0%, #E3F2FD 100%);">
                    <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2 class="mb-0">{{ $product->nama }}</h2>
                    <span class="{{ $product->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                
                <div class="mb-4" style="font-size: 2rem; font-weight: 700; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    {{ $product->formatted_price }}
                </div>
                
                <div class="row mb-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon blue me-3" style="width: 45px; height: 45px; font-size: 1rem;">
                                <i class="bi bi-box"></i>
                            </div>
                            <div>
                                <div class="small text-muted">Stok</div>
                                <div class="fw-bold">{{ $product->stok }} unit</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon pink me-3" style="width: 45px; height: 45px; font-size: 1rem;">
                                <i class="bi bi-shop"></i>
                            </div>
                            <div>
                                <div class="small text-muted">UMKM</div>
                                <div class="fw-bold">{{ $product->umkm->nama_usaha }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($product->categories->count() > 0)
                <div class="mb-4">
                    <h6 class="text-muted mb-2">Kategori</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($product->categories as $category)
                        <span class="badge bg-light text-dark px-3 py-2">
                            <i class="bi bi-{{ $category->icon ?? 'tag' }} me-1"></i>{{ $category->nama }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
                
                @if($product->deskripsi)
                <div>
                    <h6 class="text-muted mb-2">Deskripsi</h6>
                    <p class="mb-0">{{ $product->deskripsi }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
