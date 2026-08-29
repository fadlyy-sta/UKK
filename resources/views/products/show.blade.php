@extends('layouts.app')

@section('title', $product->name . ' - KlikKartini')

@section('content')
<div class="py-3 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-success text-decoration-none">Katalog Produk</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="text-success text-decoration-none">{{ $product->category->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="card card-modern p-4 p-md-5">
            <div class="row g-4 g-lg-5 align-items-center">
                <!-- Product Image Gallery Section -->
                <div class="col-lg-6">
                    <div class="position-relative mb-3 bg-light rounded-4 overflow-hidden border">
                        <img id="mainProductImage" src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="w-100 object-fit-cover rounded-4" style="max-height: 420px; object-fit: cover;" alt="{{ $product->name }}">
                        
                        @if($product->discount_percent > 0)
                            <span class="position-absolute top-0 start-0 m-3 badge badge-promo fs-6 shadow">
                                Diskon {{ $product->discount_percent }}%
                            </span>
                        @endif

                        @if($product->is_expired)
                            <span class="position-absolute top-0 end-0 m-3 badge bg-danger text-white fs-6 shadow">
                                <i class="fas fa-times-circle me-1"></i> EXPIRED
                            </span>
                        @endif
                    </div>

                    <!-- Thumbnails Gallery -->
                    @if($product->images->count() > 1)
                        <div class="d-flex gap-2 overflow-x-auto pb-2">
                            @foreach($product->images as $img)
                                <img src="{{ $img->image_path }}" class="rounded-3 border cursor-pointer opacity-75 hover-opacity-100" width="70" height="70" style="object-fit: cover;" onclick="document.getElementById('mainProductImage').src = this.src">
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Product Info & Purchase Action -->
                <div class="col-lg-6">
                    <span class="badge badge-category mb-2">{{ $product->category->name }}</span>
                    <h2 class="fw-extrabold text-dark mb-2">{{ $product->name }}</h2>

                    <!-- Stock & Sales Status -->
                    <div class="d-flex align-items-center gap-3 mb-3 small">
                        <span class="text-secondary"><i class="fas fa-boxes me-1 text-success"></i> Stok Tersedia: <strong>{{ $product->stock }} Pcs</strong></span>
                        <span class="text-secondary">|</span>
                        <span class="text-secondary"><i class="fas fa-shield-alt me-1 text-primary"></i> Toko Kelontong Terverifikasi</span>
                    </div>

                    <!-- Price Section -->
                    <div class="mb-4 p-3 bg-light rounded-4 d-inline-block w-100 border">
                        <span class="text-muted extra-small d-block text-uppercase fw-bold">Harga Produk</span>
                        <div class="d-flex align-items-baseline gap-2">
                            <h3 id="displayPrice" class="fw-extrabold text-success mb-0">
                                {{ \App\Helpers\Helper::rp($product->effective_price) }}
                            </h3>
                            @if($product->discount_percent > 0)
                                <span class="text-muted text-decoration-line-through small">{{ \App\Helpers\Helper::rp($product->price) }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- EXPIRED Product Banner Guard -->
                    @if($product->is_expired)
                        <div class="alert alert-danger rounded-4 p-3 mb-4 d-flex align-items-center gap-3">
                            <i class="fas fa-exclamation-triangle fs-3"></i>
                            <div>
                                <strong class="d-block">Produk Sudah Kedaluwarsa</strong>
                                <span class="small">Produk tidak tersedia karena sudah melewati tanggal kedaluwarsa ({{ \App\Helpers\Helper::tgl_indo($product->expired_at) }}). Pembelian telah dinonaktifkan secara otomatis.</span>
                            </div>
                        </div>
                    @endif

                    <!-- Additional Details -->
                    <div class="row g-3 mb-4 text-secondary small">
                        <div class="col-6">
                            <i class="fas fa-weight-hanging me-2 text-success"></i> <strong>Berat Kemasan:</strong> {{ $product->weight_grams }} gram
                        </div>
                        <div class="col-6">
                            <i class="fas fa-store me-2 text-success"></i> <strong>Metode:</strong> Ambil di Toko (Click & Collect)
                        </div>
                        @if($product->expired_at)
                            <div class="col-12">
                                <i class="fas fa-calendar-times me-2 text-danger"></i> <strong>Tanggal Kedaluwarsa:</strong> {{ \App\Helpers\Helper::tgl_indo($product->expired_at) }}
                                <span class="ms-2">{!! $product->expiry_badge !!}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Quantity & Action Buttons -->
                    @php
                        $inWishlist = Auth::check() && Auth::user()->hasInWishlist($product->id);
                    @endphp

                    @if($product->is_expired)
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <button type="button" class="btn btn-secondary btn-lg fs-6 px-4 py-3 rounded-pill" disabled>
                                <i class="fas fa-ban me-2"></i> Tambah ke Keranjang (Kedaluwarsa)
                            </button>

                            <button type="button" class="btn btn-outline-danger btn-lg fs-6 px-4 rounded-pill d-flex align-items-center gap-2" onclick="toggleWishlistGlobal({{ $product->id }}, this)">
                                <i class="{{ $inWishlist ? 'fas text-danger' : 'far' }} fa-heart fs-5"></i>
                                <span>{{ $inWishlist ? 'Disukai' : 'Favoritkan' }}</span>
                            </button>
                        </div>
                    @else
                        <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            <!-- Product Packaging Selection (Pcs, Pax, Dus) -->
                            @if($product->packagings && $product->packagings->count() > 0)
                                <div class="mb-4 p-3 bg-light rounded-4 border">
                                    <label class="fw-bold text-dark small d-block mb-2"><i class="fas fa-boxes text-success me-1"></i> Pilih Opsi Kemasan Produk:</label>
                                    <div class="d-flex flex-wrap gap-2" id="packagingContainer">
                                        @foreach($product->packagings as $pkg)
                                            <label class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 text-start cursor-pointer border-2 {{ $pkg->is_default ? 'active' : '' }}" onclick="selectPackaging(this, '{{ \App\Helpers\Helper::rp($pkg->price) }}')">
                                                <input type="radio" name="product_packaging_id" value="{{ $pkg->id }}" class="d-none" {{ $pkg->is_default ? 'checked' : '' }}>
                                                <span class="fw-bold d-block">{{ $pkg->name }}</span>
                                                <span class="extra-small text-muted d-block">{{ \App\Helpers\Helper::rp($pkg->price) }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="d-flex align-items-center gap-3 mb-4">
                                <label class="fw-semibold text-dark small mb-0">Jumlah Beli:</label>
                                <div class="input-group" style="width: 140px;">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="decrementQty()"><i class="fas fa-minus"></i></button>
                                    <input type="number" id="qtyInput" name="quantity" class="form-control form-control-sm text-center fw-bold" value="1" min="1" max="{{ $product->stock }}">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="incrementQty({{ $product->stock }})"><i class="fas fa-plus"></i></button>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-3">
                                <button type="submit" class="btn btn-kk-primary btn-lg fs-6 px-4">
                                    <i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang
                                </button>
                                
                                <button type="button" class="btn btn-outline-danger btn-lg fs-6 px-4 rounded-pill d-flex align-items-center gap-2" onclick="toggleWishlistGlobal({{ $product->id }}, this)">
                                    <i class="{{ $inWishlist ? 'fas text-danger' : 'far' }} fa-heart fs-5"></i>
                                    <span>{{ $inWishlist ? 'Disukai' : 'Favoritkan' }}</span>
                                </button>
                            </div>
                        </form>
                    @endif

                    <!-- Product Description Tabs -->
                    <div class="mt-4 pt-3 border-top">
                        <h5 class="fw-bold text-dark mb-2">Deskripsi Produk</h5>
                        <p class="text-secondary leading-relaxed small mb-0">
                            {{ $product->description ?? 'Tidak ada deskripsi tambahan untuk produk ini.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        @if($relatedProducts->count() > 0)
            <div class="mt-5 pt-5 border-top">
                <h4 class="fw-bold text-dark mb-4">Produk Serupa yang Mungkin Anda Sukai</h4>
                <div class="row g-4">
                    @foreach($relatedProducts as $rel)
                        <div class="col-md-3 col-6">
                            <div class="card card-modern h-100 p-2 position-relative">
                                <a href="{{ route('products.show', $rel->slug) }}" class="text-decoration-none">
                                    <div class="ratio ratio-4x3 rounded-4 overflow-hidden mb-3 bg-light">
                                        <img src="{{ $rel->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100" alt="{{ $rel->name }}">
                                    </div>
                                </a>
                                <div class="card-body p-2 d-flex flex-column">
                                    <h6 class="fw-bold text-dark mb-2 text-truncate">
                                        <a href="{{ route('products.show', $rel->slug) }}" class="text-dark text-decoration-none">{{ $rel->name }}</a>
                                    </h6>
                                    <div class="mt-auto d-flex justify-content-between align-items-center">
                                        <span class="fw-extrabold text-success small">{{ \App\Helpers\Helper::rp($rel->effective_price) }}</span>
                                        <a href="{{ route('products.show', $rel->slug) }}" class="btn btn-sm btn-outline-success rounded-circle">
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function incrementQty(maxStock) {
        let input = document.getElementById('qtyInput');
        let val = parseInt(input.value) || 1;
        if (val < maxStock) {
            input.value = val + 1;
        }
    }

    function decrementQty() {
        let input = document.getElementById('qtyInput');
        let val = parseInt(input.value) || 1;
        if (val > 1) {
            input.value = val - 1;
        }
    }

    function selectPackaging(labelElement, formattedPrice) {
        document.querySelectorAll('#packagingContainer label').forEach(lbl => {
            lbl.classList.remove('active');
        });
        labelElement.classList.add('active');
        let radio = labelElement.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
        }
        let priceDisplay = document.getElementById('displayPrice');
        if (priceDisplay && formattedPrice) {
            priceDisplay.textContent = formattedPrice;
        }
    }
</script>
@endsection
