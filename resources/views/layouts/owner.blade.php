@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar d-none d-md-block">
            <nav class="nav flex-column">
                <span class="sidebar-section">Menu Utama</span>
                
                <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                
                <span class="sidebar-section">Kelola UMKM</span>
                
                <a class="nav-link {{ request()->routeIs('owner.umkm.*') ? 'active' : '' }}" href="{{ route('owner.umkm.index') }}">
                    <i class="bi bi-shop"></i> UMKM Saya
                </a>
                
                <a class="nav-link {{ request()->routeIs('owner.products.*') ? 'active' : '' }}" href="{{ route('owner.products.index') }}">
                    <i class="bi bi-box-seam"></i> Produk Saya
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10">
            <div class="content-wrapper">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('owner-content')
            </div>
        </div>
    </div>
</div>
@endsection
