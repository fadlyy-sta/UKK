@extends('layouts.app')

@section('title', 'Lokasi Toko Kartini & Informasi Pengambilan - KlikKartini')

@section('content')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="py-4 bg-light border-bottom">
    <div class="container">
        <h3 class="fw-extrabold text-dark mb-1"><i class="fas fa-store text-success me-2"></i> Lokasi Toko Kartini & Informasi Pengambilan</h3>
        <p class="text-secondary small mb-0">Petunjuk resmi lokasi Toko Kartini Genuk Semarang dan informasi alur pengambilan pesanan (Click & Collect)</p>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <!-- Store Location & Interactive Map Section -->
        <div class="row g-4 mb-5">
            <div class="col-lg-5">
                <div class="card card-modern p-4 h-100 shadow-sm border-0">
                    <span class="badge bg-success text-white px-3 py-2 align-self-start rounded-pill mb-2 font-semibold">📍 LOKASI RESMI TOKO</span>
                    <h3 class="fw-extrabold text-dark mb-3">Toko Kartini</h3>
                    
                    <div class="mb-3 p-3 bg-light rounded-4 border small">
                        <strong class="text-dark d-block mb-1 fs-6"><i class="fas fa-map-marker-alt text-danger me-2"></i> Alamat Lengkap Toko:</strong>
                        <span class="text-secondary leading-relaxed d-block mb-2 font-semibold fs-6">
                            Toko Kartini, Genuk, Kota Semarang, Jawa Tengah 50117
                        </span>
                        <span class="text-muted extra-small d-block"><i class="fas fa-map-pin me-1 text-primary"></i> Koordinat: -6.961365, 110.468987 | Genuk, Kota Semarang</span>
                    </div>

                    <div class="mb-3 p-3 bg-light rounded-4 border small">
                        <strong class="text-dark d-block mb-1"><i class="fas fa-shopping-bag text-success me-2"></i> Sistem Penerimaan Pesanan:</strong>
                        <span class="badge bg-success-subtle text-success border border-success extra-small d-inline-block mt-1">
                            PICKUP ONLY (Ambil Langsung di Toko Kartini)
                        </span>
                        <p class="text-secondary extra-small mb-0 mt-2">
                            Seluruh pesanan diambil secara langsung di Toko Kartini setelah Anda mendapatkan notifikasi pesanan <strong>"Siap Diambil"</strong>.
                        </p>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded-4 border small">
                        <strong class="text-dark d-block mb-1"><i class="fas fa-clock text-warning me-2"></i> Jam Operasional Pengambilan:</strong>
                        <span class="text-secondary d-block">Senin - Minggu: <strong>07:00 - 21:00 WIB</strong></span>
                        <small class="text-muted extra-small d-block mt-1">*Buka setiap hari termasuk hari libur nasional</small>
                    </div>

                    <div class="d-flex flex-column gap-2 mt-auto">
                        <a href="https://maps.google.com/?q=-6.961364899564943,110.46898666955299" target="_blank" class="btn btn-kk-primary w-100 py-3 font-bold shadow">
                            <i class="fas fa-compass me-2"></i> 🧭 Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>

            <!-- Google Maps Embed & Leaflet Map Container -->
            <div class="col-lg-7">
                <div class="card card-modern p-4 h-100 shadow-sm border-0">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h5 class="fw-bold text-dark mb-0"><i class="fas fa-map-marked-alt text-success me-2"></i> Peta Lokasi Toko Kartini</h5>
                        <span class="badge bg-light text-success border border-success extra-small">
                            <i class="fas fa-check-circle me-1"></i> Posisi Akurat Sesuai Embed Google Maps
                        </span>
                    </div>
                    
                    <div class="rounded-4 overflow-hidden border shadow-sm mb-3">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d990.1014483219847!2d110.46898666955299!3d-6.961364899564943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70f32643a8fb05%3A0xe897762c59ecbbed!2sToko%20Kartini!5e0!3m2!1sid!2sid!4v1787978128370!5m2!1sid!2sid" width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                    
                    <small class="text-muted extra-small d-block">
                        <i class="fas fa-info-circle me-1"></i> Peta lokasi Toko Kartini dapat diperbesar atau digeser untuk melihat rute dari lokasi Anda.
                    </small>
                </div>
            </div>
        </div>

        <!-- Step by Step Guide Card -->
        <div class="card card-modern p-4 p-md-5">
            <h4 class="fw-bold text-dark mb-4 text-center"><i class="fas fa-list-ol text-success me-2"></i> Alur Mudah Ambil Pesanan di Toko Kartini</h4>
            
            <div class="row g-4 text-center">
                <div class="col-md-4 col-6">
                    <div class="p-3 bg-light rounded-4 h-100 border">
                        <div class="bg-success text-white p-3 rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <span class="fs-4 fw-bold">1</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Pesan Sembako</h6>
                        <p class="text-muted extra-small mb-0">Pilih produk sembako dan opsi kemasan (Pcs/Pax/Dus) lalu masukkan ke keranjang belanja.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="p-3 bg-light rounded-4 h-100 border">
                        <div class="bg-success text-white p-3 rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <span class="fs-4 fw-bold">2</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Bayar Online</h6>
                        <p class="text-muted extra-small mb-0">Bayar instan via Midtrans Snap (Transfer Bank, QRIS Gopay/ShopeePay, Kartu Kredit).</p>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="p-3 bg-light rounded-4 h-100 border">
                        <div class="bg-success text-white p-3 rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <span class="fs-4 fw-bold">3</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Toko Menyiapkan</h6>
                        <p class="text-muted extra-small mb-0">Tim Toko Kartini mengemas barang pesanan Anda dengan segar dan rapi.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="p-3 bg-light rounded-4 h-100 border">
                        <div class="bg-success text-white p-3 rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <span class="fs-4 fw-bold">4</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Notifikasi "Siap Diambil"</h6>
                        <p class="text-muted extra-small mb-0">User menerima notifikasi 🔔 ketika pesanan sudah siap diambil di Toko Kartini.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="p-3 bg-light rounded-4 h-100 border">
                        <div class="bg-success text-white p-3 rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <span class="fs-4 fw-bold">5</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Datang ke Toko</h6>
                        <p class="text-muted extra-small mb-0">Datang ke lokasi Toko Kartini dan tunjukkan No. Invoice ke kasir/admin.</p>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="p-3 bg-light rounded-4 h-100 border">
                        <div class="bg-success text-white p-3 rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <span class="fs-4 fw-bold">6</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Serah Terima Barang</h6>
                        <p class="text-muted extra-small mb-0">Admin menyerahkan barang pesanan. Pesanan selesai tanpa ongkos kirim!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
