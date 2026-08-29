@extends('layouts.app')

@section('title', 'KlikKartini - Toko Kelontong Modern Sembako Lengkap')

@section('content')
<!-- Hero Section Banner -->
<section class="py-5 bg-light position-relative overflow-hidden">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill fw-bold mb-3 d-inline-block">
                    <i class="fas fa-store me-1"></i> Toko Kelontong Modern Sembako #1 Genuk Semarang
                </span>
                <h1 class="display-4 fw-extrabold text-dark leading-tight mb-3">
                    Belanja Sembako Lengkap & Murah <span class="text-success">Siap Diambil di Toko</span>
                </h1>
                <p class="lead text-secondary mb-4">
                    Solusi belanja beras, minyak goreng, gula, susu, dan kebutuhan pokok harian Anda dengan mudah. Pesan online, bayar via Midtrans, lalu ambil langsung di Toko Kartini!
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-kk-primary btn-lg shadow-lg">
                        <i class="fas fa-shopping-basket me-2"></i> Belanja Sembako Sekarang
                    </a>
                    <a href="{{ route('howToShop') }}" class="btn btn-kk-outline btn-lg">
                        <i class="fas fa-question-circle me-2"></i> Cara Belanja
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1000&q=80" class="img-fluid rounded-4 shadow-2xl border" alt="Sembako KlikKartini">
                    <div class="position-absolute bottom-0 start-0 m-4 bg-white p-3 rounded-4 shadow-lg text-start d-none d-sm-block border" style="max-width: 260px;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 bg-success text-white rounded-circle">
                                <i class="fas fa-store fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Click & Collect</h6>
                                <small class="text-muted">Ambil Langsung di Toko Kartini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Sembako Utama -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-success fw-bold text-uppercase small">Kategori Pilihan</span>
                <h2 class="fw-bold text-dark mb-0">Jelajahi Kategori Sembako</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold">
                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                        <div class="card card-modern text-center p-3 h-100">
                            <div class="bg-success-subtle text-success p-3 rounded-circle mx-auto mb-2" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-boxes fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 small">{{ $category->name }}</h6>
                            <span class="text-muted extra-small">{{ $category->products_count }} Produk</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Promo Hari Ini & Produk Terlaris -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="fas fa-fire me-1"></i> Special Offer
                </span>
                <h2 class="fw-bold text-dark mb-0">Promo Hari Ini & Produk Terlaris</h2>
            </div>
            <a href="{{ route('products.index', ['promo' => 1]) }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">
                Lihat Semua Promo <i class="fas fa-fire ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($promoProducts as $product)
                @php
                    $isFav = Auth::check() && Auth::user()->hasInWishlist($product->id);
                @endphp
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card card-modern h-100 p-2 position-relative">
                        <!-- Badges for Expired & Discounts -->
                        <div class="position-absolute top-0 start-0 m-3 z-1 d-flex flex-column gap-1">
                            @if($product->is_expired)
                                <span class="badge bg-danger text-white rounded-pill px-3 py-1">
                                    <i class="fas fa-times-circle me-1"></i> EXPIRED
                                </span>
                            @elseif($product->discount_percent > 0)
                                <span class="badge badge-promo">Diskon {{ $product->discount_percent }}%</span>
                            @endif
                        </div>

                        <!-- Wishlist Heart Toggle Button -->
                        <button type="button" class="btn btn-light rounded-circle shadow-sm border p-2 position-absolute top-0 end-0 m-3 z-2 btn-wishlist-toggle" onclick="toggleWishlistGlobal({{ $product->id }}, this)" title="{{ $isFav ? 'Hapus dari Favorit' : 'Tambahkan ke Favorit' }}">
                            <i class="{{ $isFav ? 'fas text-danger' : 'far' }} fa-heart fs-6"></i>
                        </button>

                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                            <div class="ratio ratio-4x3 rounded-4 overflow-hidden mb-3 bg-light">
                                <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100" alt="{{ $product->name }}">
                            </div>
                        </a>

                        <div class="card-body p-2 d-flex flex-column">
                            <span class="badge badge-category mb-2 me-auto">{{ $product->category->name }}</span>
                            <h6 class="fw-bold text-dark mb-2 text-truncate" title="{{ $product->name }}">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                            </h6>

                            <div class="mt-auto pt-2">
                                <div class="d-flex align-items-baseline gap-2 mb-2">
                                    <span class="fw-bold fs-5 text-success">
                                        {{ \App\Helpers\Helper::rp($product->effective_price) }}
                                    </span>
                                    @if($product->discount_percent > 0)
                                        <span class="text-muted text-decoration-line-through small">
                                            {{ \App\Helpers\Helper::rp($product->price) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="d-flex align-items-center justify-content-between">
                                    <small class="text-muted">Stok: <strong>{{ $product->stock }}</strong></small>
                                    
                                    @if($product->is_expired)
                                        <button class="btn btn-secondary btn-sm rounded-pill px-3 py-1 extra-small fw-semibold" disabled title="Produk sudah kedaluwarsa">
                                            <i class="fas fa-ban me-1"></i> Expired
                                        </button>
                                    @elseif($product->stock <= 0)
                                        <button class="btn btn-secondary btn-sm rounded-circle p-2" disabled title="Stok Habis">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    @else
                                        <form action="{{ route('cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-kk-primary btn-sm rounded-circle p-2" title="Tambah ke Keranjang">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Keunggulan KlikKartini -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="text-success fw-bold text-uppercase small">Mengapa Memilih Kami</span>
            <h2 class="fw-bold text-dark">Keunggulan Belanja di KlikKartini</h2>
            <p class="text-muted">Komitmen kami menyajikan pengalaman belanja kebutuhan pokok terbaik, hemat, dan terpercaya.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 text-center h-100 border-0">
                    <div class="bg-success text-white rounded-4 mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-store fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Click & Collect</h5>
                    <p class="text-muted small mb-0">Pesan sembako online dan ambil langsung di Toko Kartini tanpa antri.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 text-center h-100 border-0">
                    <div class="bg-success text-white rounded-4 mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-tags fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Harga Grosir Murah</h5>
                    <p class="text-muted small mb-0">Dapatkan penawaran harga terbaik dan promo harga grosir setiap hari.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 text-center h-100 border-0">
                    <div class="bg-success text-white rounded-4 mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-leaf fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Jaminan Produk Segar</h5>
                    <p class="text-muted small mb-0">Sembako dan barang kebutuhan terjamin kualitas dan tanggal kadaluwarsanya.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 text-center h-100 border-0">
                    <div class="bg-success text-white rounded-4 mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-shield-alt fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Pembayaran Mudah</h5>
                    <p class="text-muted small mb-0">Dukung bayar otomatis Midtrans, QRIS (Gopay/OVO/ShopeePay), & Transfer Bank.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
