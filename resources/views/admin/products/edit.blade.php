@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('admin-content')
<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Produk</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
    <h1><i class="bi bi-pencil me-2"></i>Edit Produk</h1>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">Informasi Produk</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="umkm_id" class="form-label">UMKM <span class="text-danger">*</span></label>
                        <select name="umkm_id" id="umkm_id" class="form-select @error('umkm_id') is-invalid @enderror" required>
                            @foreach($umkms as $umkm)
                                <option value="{{ $umkm->id }}" {{ old('umkm_id', $product->umkm_id) == $umkm->id ? 'selected' : '' }}>
                                    {{ $umkm->nama_usaha }}
                                </option>
                            @endforeach
                        </select>
                        @error('umkm_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama', $product->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                   id="harga" name="harga" value="{{ old('harga', $product->harga) }}" min="0" step="1000" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" 
                                   id="stok" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">Foto Produk</div>
                <div class="card-body">
                    @if($product->images->count() > 0)
                    <div class="mb-3">
                        <label class="form-label">Foto Saat Ini</label>
                        <div class="image-preview">
                            @foreach($product->images as $image)
                            <div class="image-preview-item">
                                <img src="{{ $image->url }}" alt="Product image">
                                <div class="position-absolute bottom-0 start-0 end-0 p-1 d-flex justify-content-between" 
                                     style="background: rgba(0,0,0,0.5);">
                                    <form action="{{ route('admin.products.set-primary', $image) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $image->is_primary ? 'btn-warning' : 'btn-outline-light' }}" 
                                                title="Set sebagai foto utama" {{ $image->is_primary ? 'disabled' : '' }}>
                                            <i class="bi bi-star{{ $image->is_primary ? '-fill' : '' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.products.delete-image', $image) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus foto ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <label for="images" class="form-label">Tambah Foto Baru</label>
                        <input type="file" class="form-control @error('images.*') is-invalid @enderror" 
                               id="images" name="images[]" accept="image/*" multiple>
                        @error('images.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div id="imagePreview" class="image-preview"></div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Kategori</div>
                <div class="card-body">
                    @php $selectedCategories = old('categories', $product->categories->pluck('id')->toArray()) @endphp
                    @foreach($categories as $category)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="categories[]" 
                               value="{{ $category->id }}" id="cat{{ $category->id }}"
                               {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}>
                        <label class="form-check-label" for="cat{{ $category->id }}">
                            {{ $category->nama }}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">Status</div>
                <div class="card-body">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                               value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Produk Aktif</label>
                    </div>
                </div>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg me-2"></i>Batal
                </a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.getElementById('images').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    if (this.files) {
        Array.from(this.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML += `
                    <div class="image-preview-item">
                        <img src="${e.target.result}" alt="Preview ${index + 1}">
                    </div>
                `;
            }
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
@endsection
