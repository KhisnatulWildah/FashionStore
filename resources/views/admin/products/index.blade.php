@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('admin-content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-box-seam me-2"></i>Manajemen Produk</h1>
        <p class="text-muted mb-0">Kelola produk dari semua UMKM</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah Produk
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" placeholder="Cari produk..." 
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="umkm_id" class="form-select">
                    <option value="">Semua UMKM</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}" {{ request('umkm_id') == $umkm->id ? 'selected' : '' }}>
                            {{ $umkm->nama_usaha }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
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
                <div class="product-umkm mb-2">
                    <i class="bi bi-shop me-1"></i>{{ $product->umkm->nama_usaha }}
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="{{ $product->is_active ? 'badge-active' : 'badge-inactive' }}" style="font-size: 0.7rem;">
                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.products.show', $product) }}">
                                    <i class="bi bi-eye me-2"></i>Lihat
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.products.edit', $product) }}">
                                    <i class="bi bi-pencil me-2"></i>Edit
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-trash me-2"></i>Hapus
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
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
                    <p>Mulai tambahkan produk untuk UMKM</p>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Produk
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
