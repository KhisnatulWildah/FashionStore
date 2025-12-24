@extends('layouts.owner')

@section('title', 'Produk Saya')

@section('owner-content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-box-seam me-2"></i>Produk Saya</h1>
        <p class="text-muted mb-0">Kelola produk {{ $umkm->nama_usaha }}</p>
    </div>
    <a href="{{ route('owner.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah Produk
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('owner.products.index') }}" method="GET" class="row g-3">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" placeholder="Cari produk..." 
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse($products as $product)
    <div class="col-6 col-md-4 col-lg-3">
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
                <div class="product-price mb-2">{{ $product->formatted_price }}</div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">Stok: {{ $product->stok }}</small>
                    <span class="{{ $product->is_active ? 'badge-active' : 'badge-inactive' }}" style="font-size: 0.7rem;">
                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('owner.products.edit', $product) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('owner.products.destroy', $product) }}" method="POST" 
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="bi bi-box-seam"></i>
                    <h4>Belum Ada Produk</h4>
                    <p>Mulai tambahkan produk untuk mempromosikan usaha Anda</p>
                    <a href="{{ route('owner.products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Produk Pertama
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($products->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $products->withQueryString()->links() }}
</div>
@endif
@endsection
