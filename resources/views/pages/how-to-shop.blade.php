@extends('layouts.app')

@section('title', 'Cara Belanja - KlikKartini')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container text-center max-w-2xl mx-auto py-3">
        <span class="badge bg-teal-subtle text-teal border border-teal rounded-pill px-3 py-2 font-bold mb-2">Panduan Belanja</span>
        <h2 class="fw-extrabold text-dark mb-1">Cara Mudah Berbelanja di KlikKartini</h2>
        <p class="text-muted small mb-0">Ikuti 4 langkah praktis belanja kebutuhan pokok secara online dan ambil di toko</p>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 h-100 border-0 bg-white shadow-sm text-start">
                    <span class="display-4 fw-extrabold text-teal mb-3 d-block">01</span>
                    <h5 class="fw-bold text-dark mb-2">Pilih Produk</h5>
                    <p class="text-muted small mb-0">Cari produk sembako kebutuhan Anda, pilih varian kemasan (Pcs/Pax/Dus), lalu masukkan ke keranjang belanja.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 h-100 border-0 bg-white shadow-sm text-start">
                    <span class="display-4 fw-extrabold text-teal mb-3 d-block">02</span>
                    <h5 class="fw-bold text-dark mb-2">Tambah ke Keranjang</h5>
                    <p class="text-muted small mb-0">Periksa rincian kuantitas belanja di halaman keranjang sebelum melanjutkan ke halaman checkout.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 h-100 border-0 bg-white shadow-sm text-start">
                    <span class="display-4 fw-extrabold text-teal mb-3 d-block">03</span>
                    <h5 class="fw-bold text-dark mb-2">Bayar Online (Midtrans)</h5>
                    <p class="text-muted small mb-0">Selesaikan pembayaran secara otomatis via Midtrans Snap (Transfer Bank, QRIS, Kartu Kredit).</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-modern p-4 h-100 border-0 bg-white shadow-sm text-start">
                    <span class="display-4 fw-extrabold text-teal mb-3 d-block">04</span>
                    <h5 class="fw-bold text-dark mb-2">Ambil di Toko Kartini</h5>
                    <p class="text-muted small mb-0">Saat status berubah menjadi "Siap Diambil", datang ke Toko Kartini dan tunjukkan No. Invoice ke kasir/admin.</p>
                </div>
            </div>
        </div>

        <div class="mt-5 text-center">
            <a href="{{ route('products.index') }}" class="btn btn-kk-primary btn-lg rounded-pill px-5 font-bold shadow">
                <i class="fas fa-shopping-basket me-2"></i> Mulai Belanja Sembako Sekarang
            </a>
        </div>
    </div>
</div>
@endsection
