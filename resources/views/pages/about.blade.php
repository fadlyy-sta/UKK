@extends('layouts.app')

@section('title', 'Tentang Kami - KlikKartini')

@section('content')
<div class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold mb-3">Tentang KlikKartini</span>
                <h2 class="display-5 fw-extrabold text-dark mb-3">Toko Kelontong Modern Terpercaya Keluarga Indonesia</h2>
                <p class="lead text-secondary mb-4">
                    KlikKartini hadir membawa transformasi digital pada bisnis toko kelontong tradisional. Kami menghadirkan kemudahan belanja sembako, minyak goreng, beras premium, serta bumbu dapur secara online dengan harga grosir hemat dan jaminan kualitas terbaik.
                </p>
                <p class="text-muted mb-4">
                    Didirikan dengan visi memberdayakan ekonomi lokal dan memberikan kenyamanan belanja tanpa perlu antre di pasar. Semua barang langsung dikemas rapi dan diantar tepat waktu oleh kurir toko profesional kami.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card card-modern p-3 bg-light border-0">
                            <h3 class="fw-extrabold text-success mb-1">100%</h3>
                            <span class="small text-muted">Jaminan Produk Asli</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card card-modern p-3 bg-light border-0">
                            <h3 class="fw-extrabold text-success mb-1">1-3 Jam</h3>
                            <span class="small text-muted">Pengiriman Instan</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow-lg" alt="KlikKartini Store">
            </div>
        </div>
    </div>
</div>
@endsection
