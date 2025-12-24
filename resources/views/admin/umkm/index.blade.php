@extends('layouts.admin')

@section('title', 'Manajemen UMKM')

@section('admin-content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-shop me-2"></i>Manajemen UMKM</h1>
        <p class="text-muted mb-0">Kelola data UMKM yang terdaftar</p>
    </div>
    <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah UMKM
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.umkm.index') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" placeholder="Cari nama, alamat, telepon..." 
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>UMKM</th>
                        <th>Pemilik</th>
                        <th>Kontak</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkms as $umkm)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($umkm->logo_url)
                                    <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" 
                                         class="rounded-circle me-3" style="width: 45px; height: 45px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                                         style="width: 45px; height: 45px; background: linear-gradient(135deg, #E91E63 0%, #2196F3 100%);">
                                        <i class="bi bi-shop text-white"></i>
                                    </div>
                                @endif
                                <div>
                                    <strong>{{ $umkm->nama_usaha }}</strong>
                                    <div class="small text-muted">{{ Str::limit($umkm->alamat, 30) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $umkm->user->name }}</td>
                        <td>
                            <div><i class="bi bi-telephone me-1"></i>{{ $umkm->telepon }}</div>
                            @if($umkm->email)
                            <div class="small text-muted"><i class="bi bi-envelope me-1"></i>{{ $umkm->email }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $umkm->products_count ?? $umkm->products->count() }} produk</span>
                        </td>
                        <td>
                            <span class="{{ $umkm->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $umkm->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    Aksi
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.umkm.show', $umkm) }}">
                                            <i class="bi bi-eye me-2"></i>Lihat Detail
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.umkm.edit', $umkm) }}">
                                            <i class="bi bi-pencil me-2"></i>Edit
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.umkm.destroy', $umkm) }}" method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus UMKM ini? Semua produk terkait juga akan dihapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-trash me-2"></i>Hapus
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-shop"></i>
                                <h4>Belum Ada UMKM</h4>
                                <p>Mulai tambahkan UMKM untuk mengelola data</p>
                                <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-2"></i>Tambah UMKM
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
@if($umkms->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $umkms->withQueryString()->links() }}
</div>
@endif
@endsection
