@extends('layouts.admin')

@section('title', 'Tambah Produk Baru - KlikKartini Backoffice')
@section('page_title', 'Tambah Produk Baru')

@section('content')
<div class="card card-admin p-4 max-w-4xl mx-auto">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
        <h5 class="fw-bold text-dark mb-0">Formulir Tambah Produk</h5>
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

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold small text-dark">Nama Produk</label>
                <input type="text" name="name" class="form-control bg-light" placeholder="Contoh: Beras Premium Pandan Wangi 5kg" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Kategori</label>
                <select name="category_id" class="form-select bg-light" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Harga Normal (Rp)</label>
                <input type="number" name="price" class="form-control bg-light" placeholder="85000" value="{{ old('price') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Diskon (%)</label>
                <input type="number" name="discount_percent" class="form-control bg-light" placeholder="0 - 100" value="{{ old('discount_percent', 0) }}" min="0" max="100">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Jumlah Stok (Pcs)</label>
                <input type="number" name="stock" class="form-control bg-light" placeholder="50" value="{{ old('stock', 10) }}" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Berat Kemasan (Gram)</label>
                <input type="number" name="weight_grams" class="form-control bg-light" placeholder="1000" value="{{ old('weight_grams', 1000) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark"><i class="fas fa-calendar-times text-danger me-1"></i> Tanggal Kedaluwarsa (Expired)</label>
                <input type="date" name="expired_at" class="form-control bg-light" value="{{ old('expired_at') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Status Produk</label>
                <select name="status" class="form-select bg-light" required>
                    <option value="active" selected>Aktif (Tampil di Toko)</option>
                    <option value="inactive">Nonaktif (Sembunyikan)</option>
                </select>
            </div>
        </div>

        <!-- Upload Foto Produk -->
        <div class="mb-3">
            <label class="form-label fw-semibold small text-dark">Unggah Foto Produk (Bisa Pilih Lebih dari 1 Foto)</label>
            <input type="file" name="images[]" class="form-control bg-light" accept="image/*" multiple>
            <small class="text-muted extra-small">Format: JPEG, PNG, WEBP (Max 2MB per gambar)</small>
        </div>

        <!-- Or Input Image URL -->
        <div class="mb-3">
            <label class="form-label fw-semibold small text-dark">Atau Masukkan URL Gambar (Opsional)</label>
            <input type="url" name="image_urls[]" class="form-control bg-light" placeholder="https://images.unsplash.com/photo-...">
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold small text-dark">Deskripsi Produk</label>
            <textarea name="description" class="form-control bg-light" rows="4" placeholder="Tuliskan keunggulan, komposisi, atau info tambahan produk...">{{ old('description') }}</textarea>
        </div>

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="form-check">
                <input type="checkbox" name="is_featured" class="form-check-input" id="featCheck" {{ old('is_featured') ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold text-dark" for="featCheck">Produk Unggulan (Tampil di Landing Page)</label>
            </div>
        </div>

        <button type="submit" class="btn btn-success fw-bold px-4 py-2">
            <i class="fas fa-save me-1"></i> Simpan Produk Baru
        </button>
    </form>
</div>
@endsection
