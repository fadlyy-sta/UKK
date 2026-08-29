@extends('layouts.admin')

@section('title', 'Edit Produk - KlikKartini Backoffice')
@section('page_title', 'Edit Produk')

@section('content')
<div class="card card-admin p-4 max-w-4xl mx-auto">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
        <h5 class="fw-bold text-dark mb-0">Edit Data Produk: {{ $product->name }}</h5>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3 small mb-4">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold small text-dark">Nama Produk</label>
                <input type="text" name="name" class="form-control bg-light" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Kategori</label>
                <select name="category_id" class="form-select bg-light" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Harga Normal (Rp)</label>
                <input type="number" name="price" class="form-control bg-light" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Diskon (%)</label>
                <input type="number" name="discount_percent" class="form-control bg-light" value="{{ old('discount_percent', $product->discount_percent) }}" min="0" max="100">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Jumlah Stok (Pcs)</label>
                <input type="number" name="stock" class="form-control bg-light" value="{{ old('stock', $product->stock) }}" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Berat Kemasan (Gram)</label>
                <input type="number" name="weight_grams" class="form-control bg-light" value="{{ old('weight_grams', $product->weight_grams) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark"><i class="fas fa-calendar-times text-danger me-1"></i> Tanggal Kedaluwarsa (Expired)</label>
                <input type="date" name="expired_at" class="form-control bg-light" value="{{ old('expired_at', $product->expired_at ? $product->expired_at->format('Y-m-d') : '') }}">
                @if($product->expired_at)
                    <div class="mt-1">{!! $product->expiry_badge !!}</div>
                @endif
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Status Produk</label>
                <select name="status" class="form-select bg-light" required>
                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Aktif (Tampil di Toko)</option>
                    <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Nonaktif (Sembunyikan)</option>
                </select>
            </div>
        </div>

        <!-- Existing Images Preview -->
        <div class="mb-3">
            <label class="form-label fw-semibold small text-dark d-block">Foto Produk Terpasang</label>
            <div class="d-flex gap-2">
                @foreach($product->images as $img)
                    <img src="{{ $img->image_path }}" class="rounded-3 border" width="65" height="65" style="object-fit: cover;">
                @endforeach
            </div>
        </div>

        <!-- Upload Additional Images -->
        <div class="mb-3">
            <label class="form-label fw-semibold small text-dark">Tambah Foto Baru (Opsional)</label>
            <input type="file" name="images[]" class="form-control bg-light" accept="image/*" multiple>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold small text-dark">Deskripsi Produk</label>
            <textarea name="description" class="form-control bg-light" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="form-check">
                <input type="checkbox" name="is_featured" class="form-check-input" id="featCheck" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold text-dark" for="featCheck">Produk Unggulan (Tampil di Landing Page)</label>
            </div>
        </div>

        <button type="submit" class="btn btn-success fw-bold px-4 py-2">
            <i class="fas fa-save me-1"></i> Perbarui Data Produk
        </button>
    </form>
</div>
@endsection
