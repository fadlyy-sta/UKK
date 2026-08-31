@extends('layouts.app')

@section('title', 'Keranjang Belanja - KlikKartini')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h3 class="fw-extrabold text-dark mb-1"><i class="fas fa-shopping-bag text-teal me-2"></i> Keranjang Belanja Anda</h3>
            <p class="text-muted small mb-0">Periksa kembali daftar belanjaan Anda sebelum melanjutkan checkout</p>
        </div>
        <div>
            <a href="{{ route('products.index') }}" class="btn btn-kk-outline rounded-pill font-semibold px-4 py-2">
                <i class="fas fa-plus me-1"></i> Tambahkan Produk Lain
            </a>
        </div>
    </div>
</div>

<div class="py-5">
    <div class="container">
        @if(!$cart || $cart->cartItems->count() === 0)
            <!-- Empty Cart Card -->
            <div class="card card-modern text-center p-5 max-w-lg mx-auto border-0 bg-white shadow-sm">
                <div class="bg-teal-subtle text-teal p-4 rounded-circle mx-auto mb-3" style="width: 90px; height: 90px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-shopping-cart fs-1"></i>
                </div>
                <h4 class="fw-extrabold text-dark mb-2">Keranjang Belanja Anda Kosong</h4>
                <p class="text-muted small mb-4">Anda belum menambahkan produk apa pun ke dalam keranjang belanja. Yuk cari kebutuhan sembako favoritmu sekarang!</p>
                <a href="{{ route('products.index') }}" class="btn btn-kk-primary btn-lg rounded-pill fs-6 px-4 mx-auto font-bold">
                    <i class="fas fa-store me-2"></i> Mulai Berbelanja
                </a>
            </div>
        @else
            <!-- Expired Item Notice Alert -->
            @php
                $hasExpiredItems = $cart->cartItems->contains(fn($item) => $item->product->is_expired);
            @endphp

            @if($hasExpiredItems)
                <div class="alert alert-danger rounded-4 p-4 mb-4 shadow-sm border-0 d-flex align-items-center gap-3">
                    <i class="fas fa-exclamation-triangle fs-1 text-danger"></i>
                    <div>
                        <h6 class="fw-bold text-danger mb-1">Beberapa Produk di Keranjang Anda Kedaluwarsa!</h6>
                        <span class="small text-danger-emphasis">Produk yang sudah melewati tanggal kedaluwarsa tidak dapat dibeli dan otomatis dinonaktifkan. Silakan hapus produk kedaluwarsa untuk melanjutkan checkout.</span>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                <!-- Cart Items Table -->
                <div class="col-lg-8">
                    <div class="card card-modern p-4 mb-3 border-0 bg-white shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h6 class="fw-bold text-dark mb-0">Daftar Barang Dalam Keranjang</h6>
                            <a href="{{ route('products.index') }}" class="btn btn-sm btn-kk-outline rounded-pill font-semibold">
                                <i class="fas fa-plus me-1"></i> Tambahkan Produk Lain
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr class="text-muted extra-small font-bold text-uppercase">
                                        <th style="width: 45%;">Produk</th>
                                        <th style="width: 15%;" class="text-end">Harga Unit</th>
                                        <th style="width: 20%;" class="text-center">Jumlah</th>
                                        <th style="width: 15%;" class="text-end">Subtotal</th>
                                        <th style="width: 5%;" class="text-center">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody id="cartTableBody">
                                    @foreach($cart->cartItems as $item)
                                        <tr id="cartRow{{ $item->id }}" class="{{ $item->product->is_expired ? 'table-danger' : '' }}">
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ $item->product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="55" height="55" style="object-fit: cover;">
                                                    <div>
                                                        <h6 class="fw-bold text-dark mb-1 small">{{ $item->product->name }}</h6>
                                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                                            <span class="badge badge-category extra-small">{{ $item->product->category->name }}</span>
                                                            @if($item->packaging_name)
                                                                <span class="badge badge-packaging extra-small">Kemasan: {{ $item->packaging_name }}</span>
                                                            @endif
                                                        </div>
                                                        @if($item->product->is_expired)
                                                            <div class="mt-1">
                                                                <span class="badge bg-danger text-white px-2 py-1 extra-small">
                                                                    <i class="fas fa-times-circle me-1"></i> EXPIRED (Tidak Dapat Dibeli)
                                                                </span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold small">
                                                {{ \App\Helpers\Helper::rp($item->unit_price) }}
                                            </td>
                                            <td class="text-center">
                                                @if($item->product->is_expired)
                                                    <span class="text-danger extra-small fw-bold">N/A</span>
                                                @else
                                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline-block">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="input-group input-group-sm mx-auto" style="width: 110px;">
                                                            <input type="number" name="quantity" class="form-control text-center fw-bold rounded-pill" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" onchange="this.form.submit()">
                                                        </div>
                                                    </form>
                                                @endif
                                            </td>
                                            <td class="text-end fw-bold text-teal small">
                                                {{ \App\Helpers\Helper::rp($item->total_price) }}
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-link text-danger p-0" onclick="openDeleteCartModal('{{ $item->id }}', '{{ addslashes($item->product->name) }}', document.getElementById('cartRow{{ $item->id }}'))" title="Hapus dari Keranjang">
                                                    <i class="fas fa-trash-alt fs-5"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Additional Product Catalog Navigation CTA -->
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('products.index') }}" class="btn btn-kk-outline rounded-pill font-semibold btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Lanjut Belanja & Pilih Produk Lain
                        </a>
                    </div>
                </div>

                <!-- Cart Summary & Checkout Action -->
                <div class="col-lg-4">
                    <div class="card card-modern p-4 border-0 bg-white shadow-sm">
                        <h5 class="fw-extrabold text-dark mb-3 border-bottom pb-2">Ringkasan Belanja</h5>

                        @php
                            $validItemsSubtotal = $cart->cartItems->filter(fn($item) => !$item->product->is_expired)->sum('total_price');
                        @endphp

                        <div class="d-flex justify-content-between mb-3 small text-secondary fs-6">
                            <span>Subtotal Produk:</span>
                            <span id="cartSubtotalDisplay" class="fw-bold text-dark">{{ \App\Helpers\Helper::rp($validItemsSubtotal) }}</span>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between mb-4 fs-5 fw-extrabold text-dark">
                            <span>Total Pembayaran:</span>
                            <span id="cartTotalDisplay" class="text-teal">{{ \App\Helpers\Helper::rp($validItemsSubtotal) }}</span>
                        </div>

                        @if($hasExpiredItems)
                            <button type="button" class="btn btn-secondary w-100 py-3 rounded-pill fw-bold text-white shadow-sm" disabled>
                                <i class="fas fa-ban me-2"></i> Hapus Produk Expired Dahulu
                            </button>
                        @else
                            <a href="{{ route('checkout.index') }}" class="btn btn-kk-primary w-100 py-3 fs-6 font-bold shadow mb-2">
                                <i class="fas fa-arrow-right me-2"></i> Lanjut Ke Checkout
                            </a>
                        @endif

                        <a href="{{ route('products.index') }}" class="btn btn-kk-outline w-100 py-2 rounded-pill font-semibold btn-sm mt-2">
                            <i class="fas fa-plus me-1"></i> Tambahkan Produk Lain
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- CUSTOM DELETE CONFIRMATION MODAL (Bug 3 Fix) -->
<div class="modal fade" id="deleteCartModal" tabindex="-1" aria-hidden="true" style="background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(6px);">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 rounded-5 shadow-2xl p-4 text-center bg-white animate-scale-up">
            <div class="mx-auto mb-3 bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 72px; height: 72px;">
                <i class="fas fa-trash-alt fs-2 text-danger"></i>
            </div>
            
            <h4 class="fw-extrabold text-dark mb-1">Hapus Produk?</h4>
            <p class="text-muted small mb-4">Produk <strong id="deleteCartProductName" class="text-dark"></strong> akan dihapus dari keranjang belanja Anda.</p>

            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary w-100 py-2.5 font-semibold rounded-pill" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" id="confirmDeleteBtn" class="btn btn-danger w-100 py-2.5 font-bold rounded-pill shadow-sm" onclick="executeDeleteCartItem()">
                    <i class="fas fa-trash-alt me-1"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let targetDeleteId = null;
    let targetDeleteRow = null;

    function openDeleteCartModal(itemId, productName, rowElement) {
        targetDeleteId = itemId;
        targetDeleteRow = rowElement;

        let pName = document.getElementById('deleteCartProductName');
        if (pName) pName.textContent = '"' + productName + '"';

        let modalEl = document.getElementById('deleteCartModal');
        let modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modalInstance.show();
    }

    function executeDeleteCartItem() {
        if (!targetDeleteId) return;

        let btn = document.getElementById('confirmDeleteBtn');
        let origText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menghapus...';

        fetch("{{ url('/cart') }}/" + targetDeleteId, {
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
            btn.innerHTML = origText;
            let modalEl = document.getElementById('deleteCartModal');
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
                    text: 'Produk berhasil dihapus dari keranjang.',
                    showConfirmButton: false,
                    timer: 2000
                });

                if (data.is_empty) {
                    window.location.reload();
                } else {
                    if (targetDeleteRow) {
                        targetDeleteRow.remove();
                    }
                    let subtotalEl = document.getElementById('cartSubtotalDisplay');
                    let totalEl = document.getElementById('cartTotalDisplay');
                    if (subtotalEl) subtotalEl.textContent = data.subtotal_rp;
                    if (totalEl) totalEl.textContent = data.grand_total_rp;

                    let cartBadge = document.getElementById('cartBadgeCounter');
                    if (cartBadge) {
                        cartBadge.textContent = data.cart_count;
                        if (data.cart_count <= 0) cartBadge.classList.add('d-none');
                    }
                }
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = origText;
            let modalEl = document.getElementById('deleteCartModal');
            let modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Gagal',
                text: err.message || 'Gagal menghapus produk.',
                showConfirmButton: false,
                timer: 2500
            });
        });
    }
</script>
@endsection
