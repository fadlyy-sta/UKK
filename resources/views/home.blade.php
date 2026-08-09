@extends('layouts.app')

@section('title', 'KlikKartini - Toko Kelontong Modern & Belanja Sembako Hemat 2026')

@section('content')
<!-- Hero Section Banner -->
<section class="py-5 bg-white position-relative overflow-hidden">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-semibold mb-3">
                    <i class="fas fa-bolt me-1 text-warning"></i> Promo Sembako Murah Grosir & Instant Delivery
                </div>
                <h1 class="display-4 fw-extrabold text-dark tracking-tight mb-3">
                    Belanja Sembako Modern & Lengkap di <span class="text-success">KlikKartini</span>
                </h1>
                <p class="lead text-secondary mb-4">
                    Penuhi kebutuhan dapur, beras premium, minyak goreng, telur segar, hingga produk kebersihan rumah dengan harga termurah. Garansi pengiriman cepat sampai di hari yang sama!
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-kk-primary btn-lg fs-6 shadow">
                        <i class="fas fa-shopping-bag me-2"></i> Belanja Sekarang
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-kk-outline btn-lg fs-6">
                            <i class="fas fa-user-plus me-2"></i> Daftar Akun Gratis
                        </a>
                    @endguest
                </div>

                <!-- Trust Badges -->
                <div class="d-flex align-items-center gap-4 mt-5 pt-3 border-top">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-truck-fast text-success fs-3"></i>
                        <div>
                            <div class="fw-bold text-dark small">Pengiriman Instan</div>
                            <div class="text-muted extra-small">Sampai 1-3 Jam</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-shield-alt text-success fs-3"></i>
                        <div>
                            <div class="fw-bold text-dark small">100% Produk Original</div>
                            <div class="text-muted extra-small">Jaminan Kualitas</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Image Banner -->
            <div class="col-lg-6">
                <div class="position-relative">
                    <div class="card card-modern overflow-hidden border-0 p-3 bg-light shadow-lg">
                        <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1000&q=80" class="img-fluid rounded-4 shadow-sm" alt="Toko Kelontong Modern KlikKartini">
                        <div class="position-absolute bottom-0 start-0 m-4 p-3 bg-white bg-opacity-90 backdrop-blur rounded-4 shadow d-flex align-items-center gap-3">
                            <div class="bg-warning text-dark p-3 rounded-circle fw-bold fs-4">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div>
                                <div class="fw-extrabold text-dark">Diskon Sembako Hingga 20%</div>
                                <div class="small text-secondary">Khusus Pembelian Hari Ini!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Populer -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-success fw-bold text-uppercase tracking-wider small">Pilihan Lengkap</span>
                <h2 class="fw-bold text-dark mb-0">Kategori Populer</h2>
            </div>
            <a href="{{ route('products.index') }}" class="text-success fw-bold text-decoration-none">
                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($categories as $category)
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                        <div class="card card-modern text-center p-3 h-100 border-0">
                            <div class="bg-success-subtle text-success rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 65px; height: 65px;">
                                <i class="fas {{ $category->icon ?? 'fa-folder' }} fs-3"></i>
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
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card card-modern h-100 p-2 position-relative">
                        @if($product->discount_percent > 0)
                            <span class="position-absolute top-0 start-0 m-3 badge badge-promo z-1">
                                Diskon {{ $product->discount_percent }}%
                            </span>
                        @endif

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
                                    
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-kk-primary btn-sm rounded-circle p-2" title="Tambah ke Keranjang">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </form>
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
                        <i class="fas fa-shipping-fast fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Pengiriman Instan</h5>
                    <p class="text-muted small mb-0">Pesanan sembako Anda tiba hanya dalam hitungan jam langsung ke pintu rumah.</p>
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
                    <h5 class="fw-bold text-dark mb-2">Produk 100% Segar</h5>
                    <p class="text-muted small mb-0">Beras, telur, minyak, dan bumbu dapur dikontrol ketat kualitas dan kesegarannya.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 text-center h-100 border-0">
                    <div class="bg-success text-white rounded-4 mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-headset fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Layanan Ramah 24/7</h5>
                    <p class="text-muted small mb-0">Tim customer service kami siap melayani dan membantu transaksi belanja Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik Penjualan Counter -->
<section class="py-5 bg-success text-white">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="display-4 fw-extrabold mb-1">{{ number_format($totalOrdersCount) }}+</div>
                <div class="text-white-50 fw-semibold">Pesanan Terlayani</div>
            </div>
            <div class="col-md-4">
                <div class="display-4 fw-extrabold mb-1">{{ number_format($totalSatisfiedCustomers) }}+</div>
                <div class="text-white-50 fw-semibold">Pelanggan Setia</div>
            </div>
            <div class="col-md-4">
                <div class="display-4 fw-extrabold mb-1">100%</div>
                <div class="text-white-50 fw-semibold">Jaminan Kepuasan & Asli</div>
            </div>
        </div>
    </div>
</section>

<!-- Testimoni Pelanggan -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="text-success fw-bold text-uppercase small">Kata Pembeli</span>
            <h2 class="fw-bold text-dark">Testimoni Pelanggan KlikKartini</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-modern p-4 h-100 border-0 bg-light">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-secondary small fst-italic mb-3">
                        "Sangat membantu pas butuh beras dan minyak cepat. Pagi pesan, siang sudah sampai di rumah. Berasnya pulen dan kemasannya sangat rapi!"
                    </p>
                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80" class="rounded-circle" width="45" height="45" alt="Ibu Ratna">
                        <div>
                            <h6 class="fw-bold text-dark mb-0 small">Ibu Ratna Pertiwi</h6>
                            <span class="text-muted extra-small">Ibu Rumah Tangga, Coblong</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-modern p-4 h-100 border-0 bg-light">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-secondary small fst-italic mb-3">
                        "Harganya bersaing sekali dibanding toko lain. Banyak promo diskon harian, telur dan produk susu selalu dikirim dalam kondisi segar."
                    </p>
                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80" class="rounded-circle" width="45" height="45" alt="Pak Hendra">
                        <div>
                            <h6 class="fw-bold text-dark mb-0 small">Pak Hendra Wijaya</h6>
                            <span class="text-muted extra-small">Pemilik Warung Makan</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-modern p-4 h-100 border-0 bg-light">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-secondary small fst-italic mb-3">
                        "Aplikasi websitenya sangat lancar dan gampang dipakai. Pembayaran QRIS cepat, adminnya sangat responsif melayani."
                    </p>
                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80" class="rounded-circle" width="45" height="45" alt="Siti Rahma">
                        <div>
                            <h6 class="fw-bold text-dark mb-0 small">Siti Rahmawati</h6>
                            <span class="text-muted extra-small">Karyawan Swasta</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Accordion -->
<section class="py-5 bg-light">
    <div class="container max-w-4xl">
        <div class="text-center mb-5">
            <span class="text-success fw-bold text-uppercase small">Pertanyaan Populer</span>
            <h2 class="fw-bold text-dark">Tanya Jawab (FAQ)</h2>
        </div>

        <div class="accordion accordion-flush" id="faqAccordion">
            <div class="accordion-item card card-modern mb-3 border-0 overflow-hidden">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Bagaimana alur pemesanan sembako di KlikKartini?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary small">
                        Pilih barang yang Anda inginkan dari katalog, masukkan ke keranjang belanja, klik Checkout, isi alamat pengiriman, dan pilih metode pembayaran (Transfer BCA, QRIS, atau COD).
                    </div>
                </div>
            </div>

            <div class="accordion-item card card-modern mb-3 border-0 overflow-hidden">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        Berapa lama estimasi pengiriman barang?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary small">
                        Untuk wilayah Kota Bandung, kami menyediakan Kurir Toko Instant yang bisa sampai dalam waktu 1-3 jam setelah pembayaran terkonfirmasi.
                    </div>
                </div>
            </div>

            <div class="accordion-item card card-modern mb-3 border-0 overflow-hidden">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Metode pembayaran apa saja yang didukung?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary small">
                        Kami mendukung Transfer Bank BCA, Mandiri, BRI, QRIS (Gopay/OVO/Dana/ShopeePay), dan COD (Bayar Cash di Tempat).
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
