@extends('layouts.app')

@section('title', $product->name . ' - KlikKartini')

@section('content')
<div class="py-3 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-success text-decoration-none">Katalog</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="text-success text-decoration-none">{{ $product->category->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Product Gallery Images -->
            <div class="col-lg-5">
                <div class="card card-modern p-3">
                    <div class="ratio ratio-4x3 rounded-4 overflow-hidden mb-3 bg-light">
                        <img id="mainProductImage" src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100" alt="{{ $product->name }}">
                    </div>

                    <!-- Thumbnail Switcher -->
                    @if($product->images->count() > 1)
                        <div class="d-flex gap-2 overflow-x-auto pb-2">
                            @foreach($product->images as $img)
                                <img src="{{ $img->image_path }}" class="rounded-3 border cursor-pointer thumbnail-img {{ $loop->first ? 'border-success border-2' : '' }}" width="70" height="70" style="object-fit: cover;" onclick="switchMainImage('{{ $img->image_path }}', this)">
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Specs & Action Form -->
            <div class="col-lg-7">
                <div class="ps-lg-3">
                    <span class="badge badge-category mb-2">{{ $product->category->name }}</span>
                    <h2 class="fw-bold text-dark mb-3">{{ $product->name }}</h2>

                    <!-- Rating Dummy & Stok -->
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="text-warning small">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span class="text-dark fw-bold ms-1">4.9</span>
                        </div>
                        <span class="text-muted">|</span>
                        <span class="small text-secondary">Terjual 150+ pcs</span>
                        <span class="text-muted">|</span>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Stok Tersedia: {{ $product->stock }} Pcs</span>
                    </div>

                    <!-- Pricing Box -->
                    <div class="card card-modern p-3 mb-4 bg-light border-0">
                        <div class="d-flex align-items-baseline gap-3">
                            <span class="display-6 fw-extrabold text-success">
                                {{ \App\Helpers\Helper::rp($product->effective_price) }}
                            </span>
                            @if($product->discount_percent > 0)
                                <span class="text-muted text-decoration-line-through fs-5">
                                    {{ \App\Helpers\Helper::rp($product->price) }}
                                </span>
                                <span class="badge badge-promo fs-6">
                                    Hemat {{ $product->discount_percent }}%
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Additional Details -->
                    <div class="row g-3 mb-4 text-secondary small">
                        <div class="col-6">
                            <i class="fas fa-weight-hanging me-2 text-success"></i> <strong>Berat Kemasan:</strong> {{ $product->weight_grams }} gram
                        </div>
                        <div class="col-6">
                            <i class="fas fa-truck-fast me-2 text-success"></i> <strong>Pengiriman:</strong> Kurir Instan / Reguler
                        </div>
                    </div>

                    <!-- Quantity & Action Buttons -->
                    <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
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
                        </div>
                    </form>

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
                                    <div class="fw-bold text-success mt-auto">
                                        {{ \App\Helpers\Helper::rp($rel->effective_price) }}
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
    function switchMainImage(src, element) {
        document.getElementById('mainProductImage').src = src;
        document.querySelectorAll('.thumbnail-img').forEach(el => {
            el.classList.remove('border-success', 'border-2');
        });
        element.classList.add('border-success', 'border-2');
    }

    function incrementQty(maxStock) {
        const input = document.getElementById('qtyInput');
        let current = parseInt(input.value) || 1;
        if (current < maxStock) {
            input.value = current + 1;
        }
    }

    function decrementQty() {
        const input = document.getElementById('qtyInput');
        let current = parseInt(input.value) || 1;
        if (current > 1) {
            input.value = current - 1;
        }
    }
</script>
@endsection
