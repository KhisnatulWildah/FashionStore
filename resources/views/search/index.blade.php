@extends('layouts.app')

@section('title', 'Cari Produk')

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Sidebar Filter -->
        <div class="col-lg-3 mb-4">
            <div class="card sticky-top" style="top: 90px;">
                <div class="card-header">
                    <i class="bi bi-funnel me-2"></i>Filter
                </div>
                <div class="card-body">
                    <form action="{{ route('search') }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label">Kata Kunci</label>
                            <input type="text" name="q" class="form-control" placeholder="Cari produk..." 
                                   value="{{ request('q') }}">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                        {{ $category->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">UMKM</label>
                            <select name="umkm" class="form-select">
                                <option value="">Semua UMKM</option>
                                @foreach($umkms as $umkm)
                                    <option value="{{ $umkm->slug }}" {{ request('umkm') == $umkm->slug ? 'selected' : '' }}>
                                        {{ $umkm->nama_usaha }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Rentang Harga</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control" placeholder="Min" 
                                           value="{{ request('min_price') }}">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control" placeholder="Max" 
                                           value="{{ request('max_price') }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Urutkan</label>
                            <select name="sort" class="form-select">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Terapkan Filter
                        </button>
                        
                        @if(request()->hasAny(['q', 'category', 'umkm', 'min_price', 'max_price', 'sort']))
                            <a href="{{ route('search') }}" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="bi bi-x-lg me-2"></i>Reset Filter
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-0">Hasil Pencarian</h4>
                    <small class="text-muted">{{ $products->total() }} produk ditemukan</small>
                </div>
            </div>
            
            @if($products->count() > 0)
            <div class="row g-4">
                @foreach($products as $product)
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
                                <div class="product-umkm">
                                    <i class="bi bi-shop me-1"></i>{{ $product->umkm->nama_usaha }}
                                </div>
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
            
            @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
            @endif
            @else
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <i class="bi bi-search"></i>
                        <h4>Tidak Ada Produk Ditemukan</h4>
                        <p>Coba ubah kata kunci atau filter pencarian Anda</p>
                        <a href="{{ route('search') }}" class="btn btn-primary">
                            Reset Pencarian
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
