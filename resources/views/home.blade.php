@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, rgba(233, 30, 99, 0.1) 0%, rgba(33, 150, 243, 0.1) 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4" style="background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    Temukan Produk Fashion Lokal Terbaik
                </h1>
                <p class="lead text-muted mb-4">
                    Platform pendataan dan promosi UMKM Fashion Indonesia. Dukung produk lokal, bangun ekonomi bersama.
                </p>
                <div class="d-flex gap-3">
                    <a href="{{ route('search') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-search me-2"></i>Cari Produk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-shop me-2"></i>Daftarkan UMKM
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <div class="position-relative">
                    <div class="p-4 rounded-4" style="background: linear-gradient(135deg, #FCE4EC 0%, #E3F2FD 100%);">
                        <i class="bi bi-bag-heart" style="font-size: 12rem; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-icon pink mx-auto mb-3">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div class="stat-value">{{ $stats['umkm_count'] }}</div>
                    <div class="stat-label">UMKM Terdaftar</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-icon blue mx-auto mb-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-value">{{ $stats['product_count'] }}</div>
                    <div class="stat-label">Produk Tersedia</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-icon green mx-auto mb-3">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div class="stat-value">{{ $stats['category_count'] }}</div>
                    <div class="stat-label">Kategori Produk</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Product Sections -->
@if($categories->count() > 0)
    @foreach($categories as $index => $category)
        @if($category->products->count() > 0)
        <section class="py-5" style="background: {{ $index % 2 == 0 ? 'white' : 'linear-gradient(135deg, rgba(233, 30, 99, 0.03) 0%, rgba(33, 150, 243, 0.03) 100%)' }};">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center">
                        <div class="category-icon me-3" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, {{ ['#E91E63', '#2196F3', '#4CAF50', '#FF9800', '#9C27B0', '#00BCD4'][$index % 6] }} 0%, {{ ['#F06292', '#64B5F6', '#81C784', '#FFB74D', '#BA68C8', '#4DD0E1'][$index % 6] }} 100%);">
                            <i class="bi bi-{{ $category->icon ?? 'tag' }} text-white" style="font-size: 1.3rem;"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">Koleksi {{ $category->nama }}</h3>
                            <small class="text-muted">{{ $category->products_count }} produk tersedia</small>
                        </div>
                    </div>
                    <a href="{{ route('search', ['category' => $category->slug]) }}" class="btn btn-outline-primary btn-sm">
                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="row g-4">
                    @foreach($category->products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                            <div class="product-card" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; background: white;">
                                @if($product->primary_image_url)
                                    <div style="position: relative; overflow: hidden;">
                                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->nama }}" class="product-image" style="height: 200px; width: 100%; object-fit: cover; transition: transform 0.3s ease;">
                                        <div class="category-badge" style="position: absolute; top: 10px; left: 10px; background: {{ ['#E91E63', '#2196F3', '#4CAF50', '#FF9800', '#9C27B0', '#00BCD4'][$index % 6] }}; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                            {{ $category->nama }}
                                        </div>
                                    </div>
                                @else
                                    <div class="product-image d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #FCE4EC 0%, #E3F2FD 100%); position: relative;">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                        <div class="category-badge" style="position: absolute; top: 10px; left: 10px; background: {{ ['#E91E63', '#2196F3', '#4CAF50', '#FF9800', '#9C27B0', '#00BCD4'][$index % 6] }}; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                            {{ $category->nama }}
                                        </div>
                                    </div>
                                @endif
                                <div class="product-info" style="padding: 15px;">
                                    <h6 class="product-name text-truncate mb-2" style="color: #333; font-weight: 600;">{{ $product->nama }}</h6>
                                    <div class="product-price mb-2" style="color: #E91E63; font-weight: 700; font-size: 1.1rem;">{{ $product->formatted_price }}</div>
                                    <div class="product-umkm" style="color: #888; font-size: 0.85rem;">
                                        <i class="bi bi-shop me-1"></i>{{ $product->umkm->nama_usaha }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    @endforeach
@endif

<!-- Featured Products Section (Produk Terbaru) -->
@if($featuredProducts->count() > 0)
<section class="py-5" style="background: linear-gradient(135deg, rgba(233, 30, 99, 0.05) 0%, rgba(33, 150, 243, 0.05) 100%);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <div class="category-icon me-3" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="bi bi-stars text-white" style="font-size: 1.3rem;"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">Produk Terbaru</h3>
                    <small class="text-muted">Koleksi produk fashion terbaru dari UMKM lokal</small>
                </div>
            </div>
            <a href="{{ route('search') }}" class="btn btn-outline-primary btn-sm">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                    <div class="product-card" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; background: white;">
                        @if($product->primary_image_url)
                            <img src="{{ $product->primary_image_url }}" alt="{{ $product->nama }}" class="product-image" style="height: 200px; width: 100%; object-fit: cover; transition: transform 0.3s ease;">
                        @else
                            <div class="product-image d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #FCE4EC 0%, #E3F2FD 100%);">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        <div class="product-info" style="padding: 15px;">
                            <h6 class="product-name text-truncate mb-2" style="color: #333; font-weight: 600;">{{ $product->nama }}</h6>
                            <div class="product-price mb-2" style="color: #E91E63; font-weight: 700; font-size: 1.1rem;">{{ $product->formatted_price }}</div>
                            <div class="product-umkm" style="color: #888; font-size: 0.85rem;">
                                <i class="bi bi-shop me-1"></i>{{ $product->umkm->nama_usaha }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured UMKM Section -->
@if($umkms->count() > 0)
<section class="py-5" style="background: white;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">UMKM Unggulan</h2>
            <p class="text-muted">Kenali UMKM fashion lokal dengan koleksi produk terbaik</p>
        </div>
        <div class="row g-4">
            @foreach($umkms as $umkm)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('umkm.show', $umkm->slug) }}" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                @if($umkm->logo_url)
                                    <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" 
                                         class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 60px; height: 60px; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%);">
                                        <i class="bi bi-shop text-white" style="font-size: 1.5rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 text-dark">{{ $umkm->nama_usaha }}</h6>
                                <small class="text-muted">
                                    <i class="bi bi-box-seam me-1"></i>{{ $umkm->products_count }} produk
                                </small>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%);">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Punya UMKM Fashion?</h2>
        <p class="lead mb-4">Daftarkan usaha Anda dan mulai mempromosikan produk ke seluruh Indonesia!</p>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg">
            <i class="bi bi-rocket-takeoff me-2"></i>Daftar Gratis Sekarang
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="py-4" style="background: #333; color: white;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5><i class="bi bi-bag-heart-fill me-2"></i>Fashion UMKM</h5>
                <p class="text-muted">Platform pendataan dan promosi UMKM Fashion Indonesia.</p>
            </div>
            <div class="col-md-3">
                <h6>Link Cepat</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-muted text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('search') }}" class="text-muted text-decoration-none">Cari Produk</a></li>
                    <li><a href="{{ route('register') }}" class="text-muted text-decoration-none">Daftar UMKM</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Kontak</h6>
                <ul class="list-unstyled text-muted">
                    <li><i class="bi bi-envelope me-2"></i>info@fashionumkm.id</li>
                    <li><i class="bi bi-phone me-2"></i>+62 812 3456 7890</li>
                </ul>
            </div>
        </div>
        <hr class="my-4" style="border-color: #555;">
        <div class="text-center text-muted">
            <small>&copy; {{ date('Y') }} Fashion UMKM. All rights reserved.</small>
        </div>
    </div>
</footer>
@endsection
