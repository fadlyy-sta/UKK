@extends('layouts.app')

@section('title', 'KlikKartini - Belanja Kebutuhan Harian, Lebih Mudah')

@section('content')
<style>
    /* Hero Section (Matching Screenshot Halo Template Layout) */
    .hero-halo-container {
        position: relative;
        border-radius: 36px;
        overflow: hidden;
        min-height: 680px;
        background-image: url('https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
    }

    .hero-halo-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(110deg, rgba(15, 23, 42, 0.88) 0%, rgba(15, 23, 42, 0.65) 45%, rgba(15, 23, 42, 0.25) 100%);
        z-index: 1;
    }

    .hero-halo-content {
        position: relative;
        z-index: 2;
        max-width: 680px;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.15;
        letter-spacing: -0.03em;
    }

    .hero-subtitle {
        font-size: 1.15rem;
        color: #CBD5E1;
        font-weight: 500;
        line-height: 1.6;
    }

    .btn-halo-pill {
        background-color: #0F172A;
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 12px 14px 12px 28px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .btn-halo-pill:hover {
        background-color: #0D9488;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(13, 148, 136, 0.4);
    }

    .btn-halo-circle-icon {
        width: 38px;
        height: 38px;
        background-color: #ffffff;
        color: #0F172A;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 16px;
        transition: transform 0.3s ease;
    }

    .btn-halo-pill:hover .btn-halo-circle-icon {
        transform: translateX(4px);
    }

    .step-card-num {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--kk-teal);
        letter-spacing: -0.03em;
    }

    @media (max-width: 991px) {
        .hero-halo-container {
            min-height: 540px;
            border-radius: 28px;
        }
        .hero-title {
            font-size: 2.5rem;
        }
    }
</style>

<!-- 1. HERO SECTION -->
<section class="py-4">
    <div class="container">
        <div class="hero-halo-container p-4 p-md-5">
            <div class="hero-halo-overlay"></div>
            <div class="container">
                <div class="hero-halo-content">
                    <span class="badge bg-teal-subtle text-teal border border-teal rounded-pill px-3 py-2 font-semibold mb-4 d-inline-block">
                        <i class="fas fa-store me-1"></i> Toko Kelontong Modern KlikKartini
                    </span>
                    <h1 class="hero-title mb-3">
                        Belanja Kebutuhan Harian, <br>Lebih Mudah.
                    </h1>
                    <p class="hero-subtitle mb-4">
                        Pesan kebutuhan sehari-hari dengan mudah secara online dan ambil pesanan Anda langsung di Toko Kartini tanpa perlu antre.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                        <a href="{{ route('products.index') }}" class="btn-halo-pill">
                            <span>Mulai Belanja</span>
                            <div class="btn-halo-circle-icon">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </a>
                        <a href="{{ route('pickupInfo') }}" class="btn btn-kk-outline text-white border-white px-4 py-3 rounded-pill">
                            <i class="fas fa-map-marker-alt me-2"></i> Lokasi Toko Kartini
                        </a>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-4 text-white opacity-85 extra-small font-bold text-uppercase tracking-wider">
                        <span><i class="fas fa-check-circle text-teal me-1"></i> Produk Berkualitas</span>
                        <span><i class="fas fa-shield-alt text-teal me-1"></i> Pembayaran Midtrans</span>
                        <span><i class="fas fa-store text-teal me-1"></i> Ambil di Toko</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. SECTION KATEGORI -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="text-teal font-bold text-uppercase extra-small tracking-wider">Kategori Pilihan</span>
                <h2 class="fw-extrabold text-dark mb-0">Belanja Berdasarkan Kategori</h2>
                <p class="text-muted small mb-0">Temukan kebutuhan sehari-hari sesuai dengan kebutuhan Anda.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-kk-outline btn-sm rounded-pill px-4 mt-3 mt-md-0">
                Lihat Semua Kategori <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                        <div class="card card-modern text-center p-3 h-100 border-0 bg-white">
                            <div class="bg-teal-subtle text-teal p-3 rounded-circle mx-auto mb-3" style="width: 58px; height: 58px; display: flex; align-items: center; justify-content: center;">
                                @if($category->image)
                                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" style="width: 32px; height: 32px; object-fit: contain;">
                                @else
                                    <i class="fas {{ $category->icon ?? 'fa-boxes' }} fs-4"></i>
                                @endif
                            </div>
                            <h6 class="fw-bold text-dark mb-1 small">{{ $category->name }}</h6>
                            <span class="text-muted extra-small font-semibold">{{ $category->products_count }} Produk</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. PRODUK TERPOPULER -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="badge bg-danger text-white px-3 py-2 rounded-pill font-bold mb-2">
                    <i class="fas fa-fire me-1"></i> Produk Terfavorit
                </span>
                <h2 class="fw-extrabold text-dark mb-0">Produk Terpopuler</h2>
                <p class="text-muted small mb-0">Produk pilihan yang banyak diminati pelanggan Toko Kartini.</p>
            </div>
            <a href="{{ route('products.index', ['promo' => 1]) }}" class="btn btn-kk-outline btn-sm rounded-pill px-4 mt-3 mt-md-0">
                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($promoProducts as $product)
                @php
                    $isFav = Auth::check() && Auth::user()->hasInWishlist($product->id);
                @endphp
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card card-modern product-card-hover h-100 p-3 position-relative d-flex flex-column border-0 bg-light shadow-sm">
                        
                        <!-- Image Container with Hover Action Bar & Badges (Screenshot 147(1) Inspired) -->
                        <div class="product-img-wrapper rounded-4 mb-3 position-relative overflow-hidden bg-white">
                            <a href="{{ route('products.show', $product->slug) }}" class="d-block w-100 h-100">
                                <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100 product-card-img" alt="{{ $product->name }}">
                            </a>

                            <!-- Badges (Promo & Expired) -->
                            <div class="position-absolute top-0 start-0 m-3 z-2 d-flex flex-column gap-1 pointer-events-none">
                                @if($product->is_expired)
                                    <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 extra-small font-bold shadow-sm">
                                        <i class="fas fa-times-circle me-1"></i> EXPIRED
                                    </span>
                                @elseif($product->discount_percent > 0)
                                    <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 extra-small font-bold shadow-sm">
                                        -{{ $product->discount_percent }}%
                                    </span>
                                @endif
                            </div>

                            <!-- Top Right Floating Action Group (Wishlist & Quick View) -->
                            <div class="action-circle-group">
                                <button type="button" class="action-circle-btn" onclick="toggleWishlistGlobal({{ $product->id }}, this)" title="{{ $isFav ? 'Hapus dari Favorit' : 'Tambahkan ke Favorit' }}">
                                    <i class="{{ $isFav ? 'fas text-danger' : 'far' }} fa-heart fs-6"></i>
                                </button>
                                <button type="button" class="action-circle-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal{{ $product->id }}" title="Quick View Produk">
                                    <i class="fas fa-eye fs-6 text-teal"></i>
                                </button>
                            </div>

                            <!-- Bottom Add to Cart Hover Bar (Requirement 3 & 4) -->
                            <div class="bottom-cart-bar">
                                @if(!$product->is_expired && $product->stock > 0)
                                    <button type="button" class="btn btn-kk-primary w-100 btn-sm rounded-pill font-bold shadow-sm py-2" onclick="addToCartGlobal({{ $product->id }}, null, 1, this)">
                                        <i class="fas fa-cart-plus me-1"></i> + Keranjang
                                    </button>
                                @else
                                    <button class="btn btn-secondary w-100 btn-sm rounded-pill font-semibold py-2" disabled>
                                        <i class="fas fa-ban me-1"></i> {{ $product->is_expired ? 'Expired' : 'Stok Habis' }}
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-0 d-flex flex-column flex-grow-1">
                            <span class="badge badge-category mb-2 align-self-start">{{ $product->category->name }}</span>
                            <h6 class="fw-bold text-dark mb-2 text-truncate" title="{{ $product->name }}">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                            </h6>

                            <div class="mt-auto pt-2">
                                <div class="d-flex align-items-baseline gap-2 mb-2">
                                    <span class="fw-extrabold fs-5 text-teal">
                                        {{ \App\Helpers\Helper::rp($product->effective_price) }}
                                    </span>
                                    @if($product->discount_percent > 0)
                                        <span class="text-muted text-decoration-line-through small">
                                            {{ \App\Helpers\Helper::rp($product->price) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="d-flex align-items-center justify-content-between pt-2 border-top extra-small text-muted">
                                    <span>Stok: <strong>{{ $product->stock }} Pcs</strong></span>
                                    <span class="text-teal font-semibold"><i class="fas fa-store me-1"></i> Ambil di Toko</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QUICK VIEW MODAL (Screenshot 157 Inspired Requirement 2) -->
                <div class="modal fade" id="quickViewModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 rounded-5 shadow-2xl overflow-hidden bg-white animate-scale-up">
                            <div class="modal-header border-0 pb-0">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 p-md-5">
                                <div class="row g-4 align-items-center">
                                    <!-- Left: Product Image Box -->
                                    <div class="col-md-5">
                                        <div class="rounded-4 overflow-hidden border bg-light shadow-sm position-relative" style="aspect-ratio: 1/1;">
                                            <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100" alt="{{ $product->name }}">
                                        </div>
                                    </div>

                                    <!-- Right: Detailed Info (Screenshot 157 Layout) -->
                                    <div class="col-md-7">
                                        <span class="badge bg-teal-subtle text-teal border border-teal rounded-pill px-3 py-1 font-semibold mb-2 d-inline-block">
                                            {{ $product->category->name }}
                                        </span>
                                        <h3 class="fw-extrabold text-dark mb-2">{{ $product->name }}</h3>
                                        
                                        <div class="d-flex align-items-center gap-3 text-secondary extra-small mb-3">
                                            <span><i class="fas fa-boxes text-teal me-1"></i> Stok Tersedia: <strong>{{ $product->stock }} Pcs</strong></span>
                                            <span>|</span>
                                            <span class="text-teal font-semibold"><i class="fas fa-check-circle me-1"></i> Toko Kelontong Terverifikasi</span>
                                        </div>

                                        <!-- Price Display Card -->
                                        <div class="p-3 bg-light rounded-4 border mb-3">
                                            <span class="text-muted extra-small d-block text-uppercase font-bold tracking-wider">HARGA PRODUK</span>
                                            <h2 class="fw-extrabold text-teal mb-0" id="qvPriceDisplayHome{{ $product->id }}">
                                                {{ \App\Helpers\Helper::rp($product->effective_price) }}
                                            </h2>
                                        </div>

                                        <!-- Details Metadata -->
                                        <div class="row g-2 mb-3 text-muted extra-small">
                                            <div class="col-6"><i class="fas fa-weight-hanging me-1 text-teal"></i> Berat Kemasan: <strong>{{ $product->weight ?? 250 }} gram</strong></div>
                                            <div class="col-6"><i class="fas fa-store me-1 text-teal"></i> Metode: <strong>Ambil di Toko (Click & Collect)</strong></div>
                                        </div>

                                        @if($product->expiry_date)
                                            <div class="mb-3 p-2.5 rounded-3 bg-light border d-flex align-items-center justify-content-between extra-small">
                                                <span><i class="fas fa-calendar-alt text-teal me-1"></i> Tanggal Kedaluwarsa: <strong>{{ \App\Helpers\Helper::tgl_indo($product->expiry_date) }}</strong></span>
                                                <span class="badge bg-teal text-white rounded-pill px-2.5 py-1">MASIH SEGAR</span>
                                            </div>
                                        @endif

                                        <!-- Packaging Variant Selector Pills -->
                                        @if($product->packagings && $product->packagings->count() > 0)
                                            <div class="mb-3 p-3 bg-light rounded-4 border">
                                                <label class="fw-bold text-dark small d-block mb-2"><i class="fas fa-box-open text-teal me-1"></i> Pilih Opsi Kemasan Produk:</label>
                                                <div class="packaging-options-container d-flex flex-wrap gap-2">
                                                    @foreach($product->packagings as $pkg)
                                                        <label class="btn-packaging-option {{ $pkg->is_default ? 'active' : '' }}" onclick="selectPackagingOption('qvPriceDisplayHome{{ $product->id }}', '{{ \App\Helpers\Helper::rp($pkg->price) }}', this)">
                                                            <input type="radio" name="qv_packaging_id_{{ $product->id }}" value="{{ $pkg->id }}" class="d-none" {{ $pkg->is_default ? 'checked' : '' }}>
                                                            <span>{{ $pkg->name }} ({{ \App\Helpers\Helper::rp($pkg->price) }})</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Quantity Selector -->
                                        <div class="d-flex align-items-center gap-3 mb-4">
                                            <label class="fw-bold text-dark small mb-0">Jumlah Beli:</label>
                                            <div class="input-group input-group-sm rounded-pill border overflow-hidden" style="width: 120px;">
                                                <button type="button" class="btn btn-light border-end" onclick="let inp = document.getElementById('qvQtyHome{{ $product->id }}'); if(parseInt(inp.value)>1) inp.value = parseInt(inp.value)-1;"><i class="fas fa-minus small"></i></button>
                                                <input type="number" id="qvQtyHome{{ $product->id }}" class="form-control form-control-sm text-center fw-bold border-0 bg-white" value="1" min="1" max="{{ $product->stock }}">
                                                <button type="button" class="btn btn-light border-start" onclick="let inp = document.getElementById('qvQtyHome{{ $product->id }}'); if(parseInt(inp.value)<{{ $product->stock }}) inp.value = parseInt(inp.value)+1;"><i class="fas fa-plus small"></i></button>
                                            </div>
                                        </div>

                                        <!-- Action Buttons (Add to Cart, Wishlist, Full Details) -->
                                        <div class="d-flex flex-wrap gap-2">
                                            @if(!$product->is_expired && $product->stock > 0)
                                                <button type="button" class="btn btn-kk-primary flex-grow-1 py-3 font-bold rounded-pill shadow-sm" onclick="let pkg = document.querySelector('input[name=\'qv_packaging_id_{{ $product->id }}\']:checked'); addToCartGlobal({{ $product->id }}, pkg ? pkg.value : null, document.getElementById('qvQtyHome{{ $product->id }}').value, this)">
                                                    <i class="fas fa-cart-plus me-2"></i> Tambah Ke Keranjang
                                                </button>
                                            @else
                                                <button class="btn btn-secondary flex-grow-1 py-3 font-bold rounded-pill" disabled>
                                                    <i class="fas fa-ban me-2"></i> Tidak Dapat Dibeli
                                                </button>
                                            @endif
                                            
                                            <button type="button" class="btn btn-outline-danger py-3 px-4 font-semibold rounded-pill" onclick="toggleWishlistGlobal({{ $product->id }}, this)">
                                                <i class="{{ $isFav ? 'fas text-danger' : 'far' }} fa-heart me-1"></i> Favoritkan
                                            </button>
                                        </div>

                                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-kk-outline w-100 py-2.5 font-semibold rounded-pill mt-2 text-center">
                                            <i class="fas fa-external-link-alt me-2"></i> Lihat Detail Lengkap
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. HIGHLIGHT BANNER PICKUP STORE -->
<section class="py-5">
    <div class="container">
        <div class="card p-4 p-md-5 border-0 bg-dark text-white rounded-5 position-relative overflow-hidden shadow-lg">
            <div class="row align-items-center g-4 position-relative z-2">
                <div class="col-lg-7">
                    <span class="badge bg-teal text-white rounded-pill px-3 py-2 font-bold mb-3 d-inline-block">
                        <i class="fas fa-store me-1"></i> AMBIL PESANAN DI TOKO (CLICK & COLLECT)
                    </span>
                    <h2 class="display-6 fw-extrabold text-white mb-3">
                        Belanja Online, Ambil di Toko Kartini
                    </h2>
                    <p class="text-slate-300 lead mb-4 fs-6">
                        Pesan kebutuhan harian secara online, lakukan pembayaran aman via Midtrans, dan tunggu notifikasi saat pesanan Anda siap diambil tanpa perlu antre di toko.
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-kk-primary btn-lg rounded-pill px-5 py-3 font-bold">
                        Belanja Sekarang <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 border border-slate-700 shadow-2xl" style="max-height: 280px; object-fit: cover;" alt="Pickup Store">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. CARA BELANJA -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="text-teal font-bold text-uppercase extra-small tracking-wider">Panduan Praktis</span>
            <h2 class="fw-extrabold text-dark mb-2">Belanja di KlikKartini Sangat Mudah</h2>
            <p class="text-muted small">4 langkah sederhana untuk berbelanja kebutuhan pokok online dan ambil di toko.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 h-100 border-0 text-start bg-white">
                    <span class="step-card-num mb-2">01</span>
                    <h5 class="fw-bold text-dark mb-2">Pilih Produk</h5>
                    <p class="text-muted small mb-0">Cari produk kebutuhan harian dan pilih opsi kemasan yang Anda inginkan.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 h-100 border-0 text-start bg-white">
                    <span class="step-card-num mb-2">02</span>
                    <h5 class="fw-bold text-dark mb-2">Tambah ke Keranjang</h5>
                    <p class="text-muted small mb-0">Masukkan produk ke keranjang dan periksa kembali daftar belanjaan Anda.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 h-100 border-0 text-start bg-white">
                    <span class="step-card-num mb-2">03</span>
                    <h5 class="fw-bold text-dark mb-2">Lakukan Pembayaran</h5>
                    <p class="text-muted small mb-0">Bayar secara instan dan aman via Midtrans (Transfer Bank, QRIS, Kartu Kredit).</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 h-100 border-0 text-start bg-white">
                    <span class="step-card-num mb-2">04</span>
                    <h5 class="fw-bold text-dark mb-2">Tunggu Pesanan Siap Diambil</h5>
                    <p class="text-muted small mb-0">Dapatkan notifikasi status "Siap Diambil", lalu datang ke Toko Kartini.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. LOKASI TOKO KARTINI MAPS SECTION -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <span class="badge bg-teal text-white rounded-pill px-3 py-2 font-bold mb-3 d-inline-block">
                    📍 LOKASI RESMI TOKO
                </span>
                <h2 class="fw-extrabold text-dark mb-3">Lokasi Toko Kartini</h2>
                <p class="text-muted leading-relaxed mb-4">
                    Kunjungi toko fisik Toko Kartini untuk mengambil pesanan sembako Anda yang telah berstatus <strong>"Siap Diambil"</strong>.
                </p>

                <div class="p-3 bg-light rounded-4 border mb-4 small">
                    <strong class="text-dark d-block mb-1 fs-6"><i class="fas fa-building text-teal me-2"></i> Toko Kartini</strong>
                    <span class="text-secondary d-block mb-2">Toko Kartini, Genuk, Kota Semarang, Jawa Tengah 50117</span>
                    <span class="badge bg-teal-subtle text-teal border border-teal extra-small">
                        <i class="fas fa-clock me-1"></i> Jam Buka: 07:00 - 21:00 WIB
                    </span>
                </div>

                <a href="https://maps.google.com/?q=-6.961364899564943,110.46898666955299" target="_blank" class="btn btn-kk-primary btn-lg rounded-pill px-4 font-bold shadow">
                    <i class="fas fa-compass me-2"></i> 🧭 Buka di Google Maps
                </a>
            </div>

            <div class="col-lg-7">
                <div class="card card-modern p-3 border-0 bg-light rounded-5 shadow-sm overflow-hidden">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d990.1014483219847!2d110.46898666955299!3d-6.961364899564943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70f32643a8fb05%3A0xe897762c59ecbbed!2sToko%20Kartini!5e0!3m2!1sid!2sid!4v1787978128370!5m2!1sid!2sid" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" class="rounded-4"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
