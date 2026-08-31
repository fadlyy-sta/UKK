@extends('layouts.admin')

@section('title', 'Kelola Produk - KlikKartini Backoffice')
@section('page_title', 'Manajemen Produk')

@section('content')
<div class="card card-admin p-4">
    <!-- Top Action Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-success fw-bold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah Produk Baru
            </a>
            <a href="{{ route('admin.expiry.index') }}" class="btn btn-outline-danger fw-semibold px-3 py-2 rounded-3">
                <i class="fas fa-calendar-times me-1"></i> Expiry Monitoring
            </a>
            <a href="{{ route('admin.products.trash') }}" class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 position-relative">
                <i class="fas fa-trash-alt me-1"></i> Sampah
                @if($trashedCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $trashedCount }}
                    </span>
                @endif
            </a>
        </div>

        <!-- Search & Filter Form -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Cari produk..." value="{{ request('search') }}">
            
            <select name="category_id" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="sort" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="expired_asc" {{ request('sort') == 'expired_asc' ? 'selected' : '' }}>Terdekat Expired</option>
                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Termurah</option>
                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Termahal</option>
                <option value="stock_low" {{ request('sort') == 'stock_low' ? 'selected' : '' }}>Stok Terendah</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm px-3"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <!-- Product Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Tgl Expired</th>
                    <th class="text-center">Status Expiry</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr id="productRow{{ $product->id }}">
                        <td>
                            <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="50" height="50" style="object-fit: cover;">
                        </td>
                        <td>
                            <strong class="text-dark d-block text-truncate" style="max-width: 220px;">{{ $product->name }}</strong>
                            <span class="text-muted extra-small">Berat: {{ $product->weight_grams }}g</span>
                        </td>
                        <td>
                            <span class="badge badge-category">{{ $product->category->name }}</span>
                        </td>
                        <td class="text-end fw-bold text-success">
                            {{ \App\Helpers\Helper::rp($product->effective_price) }}
                        </td>
                        <td class="text-center">
                            @if($product->stock <= 10)
                                <span class="badge bg-danger rounded-pill px-3 py-1">{{ $product->stock }} Pcs</span>
                            @else
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">{{ $product->stock }} Pcs</span>
                            @endif
                        </td>
                        <td class="text-center extra-small font-monospace">
                            {{ $product->expired_at ? \App\Helpers\Helper::tgl_indo($product->expired_at) : 'Belum diisi' }}
                        </td>
                        <td class="text-center">
                            {!! $product->expiry_badge !!}
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-light btn-sm text-primary" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <button type="button" class="btn btn-light btn-sm text-danger" title="Hapus Produk (Soft Delete)" onclick="openDeleteProductModal('{{ $product->id }}', '{{ addslashes($product->name) }}', document.getElementById('productRow{{ $product->id }}'), this)">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3 d-flex justify-content-center">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- CUSTOM DELETE PRODUCT CONFIRMATION MODAL -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-hidden="true" style="background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(6px);">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 rounded-5 shadow-2xl p-4 text-center bg-white">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>

            <div class="mx-auto mb-3 bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 72px; height: 72px;">
                <i class="fas fa-trash-alt fs-2 text-danger"></i>
            </div>
            
            <h4 class="fw-extrabold text-dark mb-1">Hapus Produk?</h4>
            <p class="text-muted small mb-2">
                Anda yakin ingin memindahkan produk <strong id="deleteProductName" class="text-dark"></strong> ke sampah?
            </p>

            <div class="p-2.5 rounded-3 bg-light border text-muted extra-small mb-4 text-start">
                <i class="fas fa-info-circle text-teal me-1"></i> Produk akan menggunakan sistem <strong>Soft Delete</strong> dan masih dapat dipulihkan jika fitur restore tersedia.
            </div>

            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary w-100 py-2.5 font-semibold rounded-pill" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" id="confirmDeleteProductBtn" class="btn btn-danger w-100 py-2.5 font-bold rounded-pill shadow-sm" onclick="executeDeleteProduct()">
                    <i class="fas fa-trash-alt me-1"></i> Hapus Produk
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let targetDeleteProductId = null;
    let targetDeleteProductRow = null;
    let lastFocusedDeleteBtn = null;

    function openDeleteProductModal(productId, productName, rowElement, triggerBtn) {
        targetDeleteProductId = productId;
        targetDeleteProductRow = rowElement;
        lastFocusedDeleteBtn = triggerBtn;

        let pName = document.getElementById('deleteProductName');
        if (pName) pName.textContent = '"' + productName + '"';

        let modalEl = document.getElementById('deleteProductModal');
        let modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modalInstance.show();
    }

    function executeDeleteProduct() {
        if (!targetDeleteProductId) return;

        let btn = document.getElementById('confirmDeleteProductBtn');
        let origContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menghapus...';

        fetch("{{ url('/admin/products') }}/" + targetDeleteProductId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(async response => {
            btn.disabled = false;
            btn.innerHTML = origContent;

            let modalEl = document.getElementById('deleteProductModal');
            let modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();

            const isJson = response.headers.get('content-type')?.includes('application/json');
            const data = isJson ? await response.json() : null;

            if (!response.ok) {
                const errorMsg = (data && data.message) ? data.message : 'Gagal menghapus produk.';
                throw new Error(errorMsg);
            }
            return data;
        })
        .then(data => {
            if (data && data.success) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Produk berhasil dipindahkan ke sampah',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true
                });

                if (targetDeleteProductRow) {
                    targetDeleteProductRow.style.transition = 'all 0.3s ease';
                    targetDeleteProductRow.style.opacity = '0';
                    targetDeleteProductRow.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        targetDeleteProductRow.remove();
                    }, 300);
                }

                if (lastFocusedDeleteBtn) {
                    lastFocusedDeleteBtn.focus();
                }
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = origContent;

            let modalEl = document.getElementById('deleteProductModal');
            let modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Gagal',
                text: err.message || 'Gagal menghapus produk.',
                showConfirmButton: false,
                timer: 3000
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        let modalEl = document.getElementById('deleteProductModal');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                if (lastFocusedDeleteBtn) {
                    lastFocusedDeleteBtn.focus();
                }
            });
        }
    });
</script>
@endsection
