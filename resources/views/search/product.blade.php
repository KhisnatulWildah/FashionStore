@extends('layouts.app')

@section('title', $product->nama)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('search') }}">Produk</a></li>
            <li class="breadcrumb-item active">{{ $product->nama }}</li>
        </ol>
    </nav>
    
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
                    
                    @if($product->images->count() > 1)
                    <div class="d-flex gap-2 mt-3 overflow-auto">
                        @foreach($product->images as $index => $image)
                        <img src="{{ $image->url }}" alt="Thumbnail" data-bs-target="#productCarousel" data-bs-slide-to="{{ $index }}"
                             class="rounded cursor-pointer" style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;">
                        @endforeach
                    </div>
                    @endif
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
                    <h1 class="h3 mb-3">{{ $product->nama }}</h1>
                    
                    <div class="mb-4" style="font-size: 2rem; font-weight: 700; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        {{ $product->formatted_price }}
                    </div>
                    
                    @if($product->categories->count() > 0)
                    <div class="mb-4">
                        @foreach($product->categories as $category)
                        <a href="{{ route('search', ['category' => $category->slug]) }}" 
                           class="badge bg-light text-dark text-decoration-none px-3 py-2 me-2">
                            <i class="bi bi-{{ $category->icon ?? 'tag' }} me-1"></i>{{ $category->nama }}
                        </a>
                        @endforeach
                    </div>
                    @endif
                    
                    <div class="mb-4">
                        <span class="{{ $product->stok > 0 ? 'badge-active' : 'badge-inactive' }}">
                            {{ $product->stok > 0 ? 'Stok: ' . $product->stok . ' unit' : 'Stok Habis' }}
                        </span>
                    </div>
                    
                    @if($product->deskripsi)
                    <div class="mb-4">
                        <h5>Deskripsi Produk</h5>
                        <p class="text-muted">{{ $product->deskripsi }}</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- UMKM Info -->
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('umkm.show', $product->umkm->slug) }}" class="text-decoration-none">
                        <div class="d-flex align-items-center">
                            @if($product->umkm->logo_url)
                                <img src="{{ $product->umkm->logo_url }}" alt="{{ $product->umkm->nama_usaha }}" 
                                     class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 60px; height: 60px; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%);">
                                    <i class="bi bi-shop text-white" style="font-size: 1.5rem;"></i>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <h6 class="mb-0 text-dark">{{ $product->umkm->nama_usaha }}</h6>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>{{ Str::limit($product->umkm->alamat, 40) }}
                                </small>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-5">
        <h4 class="mb-4">Produk Terkait</h4>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
            <div class="col-6 col-md-3">
                <a href="{{ route('product.show', $related->slug) }}" class="text-decoration-none">
                    <div class="product-card h-100">
                        @if($related->primary_image_url)
                            <img src="{{ $related->primary_image_url }}" alt="{{ $related->nama }}" class="product-image">
                        @else
                            <div class="product-image d-flex align-items-center justify-content-center" style="background: #f0f0f0;">
                                <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                            </div>
                        @endif
                        <div class="product-info">
                            <h6 class="product-name text-truncate">{{ $related->nama }}</h6>
                            <div class="product-price">{{ $related->formatted_price }}</div>
                            <div class="product-umkm">
                                <i class="bi bi-shop me-1"></i>{{ $related->umkm->nama_usaha }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
