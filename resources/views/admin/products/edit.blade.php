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

        <div class="row g-3 mb-4">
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

        <!-- 📦 DYNAMIC PACKAGING VARIANTS SECTION -->
        <div class="card p-3 bg-light rounded-4 border mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="fas fa-boxes text-success me-2"></i> 📦 Opsi Kemasan & Satuan Produk</h6>
                    <small class="text-muted extra-small">Tambahkan berbagai varian kemasan seperti 1 Pcs, 1 Pax, 1 Dus, 1 Botol, 1 Kg, dll.</small>
                </div>
                <button type="button" class="btn btn-success btn-sm rounded-pill font-semibold" onclick="addPackagingRow()">
                    <i class="fas fa-plus me-1"></i> + Tambah Opsi Kemasan
                </button>
            </div>

            <div id="packagingContainer" class="d-flex flex-column gap-2">
                @if($product->packagings && $product->packagings->count() > 0)
                    @foreach($product->packagings as $index => $pkg)
                        <div class="row g-2 align-items-center packaging-row p-2 bg-white rounded-3 border">
                            <div class="col-md-4">
                                <label class="extra-small text-muted fw-bold mb-1">Nama Kemasan / Satuan</label>
                                <input type="text" name="packagings[{{ $index }}][name]" class="form-control form-control-sm" placeholder="Contoh: 1 Pcs" value="{{ old('packagings.' . $index . '.name', $pkg->name) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="extra-small text-muted fw-bold mb-1">Harga Kemasan (Rp)</label>
                                <input type="number" name="packagings[{{ $index }}][price]" class="form-control form-control-sm" placeholder="Harga" value="{{ old('packagings.' . $index . '.price', (int)$pkg->price) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="extra-small text-muted fw-bold mb-1">Jumlah Isi (Pcs)</label>
                                <input type="number" name="packagings[{{ $index }}][multiplier_qty]" class="form-control form-control-sm" placeholder="1" value="{{ old('packagings.' . $index . '.multiplier_qty', $pkg->multiplier_qty ?? 1) }}" min="1">
                            </div>
                            <div class="col-md-1 text-center pt-3">
                                <button type="button" class="btn btn-link text-danger p-0" onclick="removePackagingRow(this)"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Fallback if product has no packagings -->
                    <div class="row g-2 align-items-center packaging-row p-2 bg-white rounded-3 border">
                        <div class="col-md-4">
                            <label class="extra-small text-muted fw-bold mb-1">Nama Kemasan / Satuan</label>
                            <input type="text" name="packagings[0][name]" class="form-control form-control-sm" placeholder="Contoh: 1 Pcs" value="1 Pcs" required>
                        </div>
                        <div class="col-md-4">
                            <label class="extra-small text-muted fw-bold mb-1">Harga Kemasan (Rp)</label>
                            <input type="number" name="packagings[0][price]" class="form-control form-control-sm" placeholder="Harga" value="{{ (int)$product->effective_price }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="extra-small text-muted fw-bold mb-1">Jumlah Isi (Pcs)</label>
                            <input type="number" name="packagings[0][multiplier_qty]" class="form-control form-control-sm" placeholder="1" value="1" min="1">
                        </div>
                        <div class="col-md-1 text-center pt-3">
                            <button type="button" class="btn btn-link text-danger p-0" onclick="removePackagingRow(this)"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                @endif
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

@section('scripts')
<script>
    let packagingIndex = {{ max($product->packagings ? $product->packagings->count() : 1, 1) }};

    function addPackagingRow(name = '', price = '', multiplier = 1) {
        const container = document.getElementById('packagingContainer');
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center packaging-row p-2 bg-white rounded-3 border';
        row.innerHTML = `
            <div class="col-md-4">
                <label class="extra-small text-muted fw-bold mb-1">Nama Kemasan / Satuan</label>
                <input type="text" name="packagings[${packagingIndex}][name]" class="form-control form-control-sm" placeholder="Contoh: 1 Pax / 1 Dus / 500 Gram" value="${name}" required>
            </div>
            <div class="col-md-4">
                <label class="extra-small text-muted fw-bold mb-1">Harga Kemasan (Rp)</label>
                <input type="number" name="packagings[${packagingIndex}][price]" class="form-control form-control-sm" placeholder="Harga Kemasan" value="${price}" required>
            </div>
            <div class="col-md-3">
                <label class="extra-small text-muted fw-bold mb-1">Jumlah Isi (Pcs)</label>
                <input type="number" name="packagings[${packagingIndex}][multiplier_qty]" class="form-control form-control-sm" placeholder="1" value="${multiplier}" min="1">
            </div>
            <div class="col-md-1 text-center pt-3">
                <button type="button" class="btn btn-link text-danger p-0" onclick="removePackagingRow(this)"><i class="fas fa-trash-alt"></i></button>
            </div>
        `;
        container.appendChild(row);
        packagingIndex++;
    }

    function removePackagingRow(btn) {
        const rows = document.querySelectorAll('.packaging-row');
        if (rows.length > 1) {
            btn.closest('.packaging-row').remove();
        } else {
            alert('Minimal harus ada 1 opsi kemasan produk!');
        }
    }
</script>
@endsection
