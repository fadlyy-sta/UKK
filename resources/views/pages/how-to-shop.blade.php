@extends('layouts.app')

@section('title', 'Cara Belanja - KlikKartini')

@section('content')
<div class="py-5 bg-light">
    <div class="container max-w-4xl">
        <div class="text-center mb-5">
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold mb-2">Panduan Belanja</span>
            <h2 class="fw-bold text-dark">4 Langkah Mudah Belanja Sembako di KlikKartini</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-modern p-4 h-100 border-0">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success text-white rounded-circle fw-bold fs-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">1</div>
                        <h5 class="fw-bold text-dark mb-0">Pilih Produk</h5>
                    </div>
                    <p class="text-muted small mb-0">Cari beras, minyak, susu, atau kebutuhan dapur melalui pencarian atau kategori. Klik produk dan pilih jumlah yang Anda butuhkan.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-modern p-4 h-100 border-0">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success text-white rounded-circle fw-bold fs-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">2</div>
                        <h5 class="fw-bold text-dark mb-0">Masukkan Keranjang</h5>
                    </div>
                    <p class="text-muted small mb-0">Klik tombol "Tambah ke Keranjang". Anda bisa menambah beberapa produk berbeda sekaligus dan mengecek total belanjaan Anda.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-modern p-4 h-100 border-0">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success text-white rounded-circle fw-bold fs-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">3</div>
                        <h5 class="fw-bold text-dark mb-0">Isi Alamat & Bayar</h5>
                    </div>
                    <p class="text-muted small mb-0">Masuk ke halaman Checkout, lengkapi alamat pengiriman, pilih kurir instan/reguler, dan pilih pembayaran (Transfer BCA, QRIS, atau COD).</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-modern p-4 h-100 border-0">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success text-white rounded-circle fw-bold fs-4 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">4</div>
                        <h5 class="fw-bold text-dark mb-0">Barang Tiba!</h5>
                    </div>
                    <p class="text-muted small mb-0">Tim kami akan mengemas pesanan dengan aman dan kurir akan mengantarkan barang sampai di depan pintu Anda.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
