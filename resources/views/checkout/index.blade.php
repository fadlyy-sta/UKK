@extends('layouts.app')

@section('title', 'Checkout Pesanan - KlikKartini')

@section('content')
<div class="py-3 bg-white border-bottom">
    <div class="container">
        <h4 class="fw-extrabold text-dark mb-0"><i class="fas fa-store text-teal me-2"></i> Checkout Pesanan (Ambil di Toko Kartini)</h4>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
            @csrf
            <div class="row g-4">
                <!-- Pickup & Purchaser Details -->
                <div class="col-lg-7">
                    <!-- Pickup Method Banner Card -->
                    <div class="card card-modern p-4 mb-4 border-start border-4 border-teal bg-teal-subtle">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-teal text-white p-3 rounded-circle fs-3 shadow-sm">
                                <i class="fas fa-store"></i>
                            </div>
                            <div>
                                <span class="badge bg-teal text-white px-3 py-1 mb-1 font-bold rounded-pill">METODE PENERIMAAN</span>
                                <h5 class="fw-extrabold text-dark mb-1">Ambil Langsung di Toko Kartini (Click & Collect)</h5>
                                <p class="text-slate-600 small mb-0">
                                    Pesanan Anda akan disiapkan oleh Toko Kartini setelah pembayaran berhasil. Anda dapat mengambil pesanan secara langsung di toko setelah status berubah menjadi <strong>"Siap Diambil"</strong>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Store Location Info Card -->
                    <div class="card card-modern p-4 mb-4 border-0 bg-white shadow-sm">
                        <h6 class="fw-bold text-dark mb-3"><i class="fas fa-map-marked-alt text-teal me-2"></i> Lokasi Pengambilan Pesanan</h6>
                        <div class="p-3 bg-light rounded-4 border">
                            <strong class="text-dark d-block mb-1 fs-6"><i class="fas fa-building text-teal me-2"></i> Toko Kartini</strong>
                            <p class="text-muted small mb-2">
                                Toko Kartini, Genuk, Kota Semarang, Jawa Tengah 50117
                            </p>
                            <span class="badge bg-teal-subtle text-teal border border-teal extra-small">
                                <i class="fas fa-clock me-1"></i> Jam Operasional Toko: 07:00 - 21:00 WIB
                            </span>
                        </div>
                    </div>

                    <!-- Purchaser / Identity Card -->
                    <div class="card card-modern p-4 mb-4 border-0 bg-white shadow-sm">
                        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-user-check text-primary me-2"></i> Informasi Pengambil Pesanan</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Nama Pengambil Pesanan</label>
                            <input type="text" name="recipient_name" class="form-control bg-light rounded-pill px-3 py-2 border-0" value="{{ old('recipient_name', Auth::user()->name) }}" required placeholder="Nama lengkap pengambil...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Nomor WhatsApp / Telepon (Untuk Konfirmasi Pengambilan)</label>
                            <input type="tel" inputmode="numeric" name="recipient_phone" class="form-control bg-light rounded-pill px-3 py-2 border-0" value="{{ old('recipient_phone', Auth::user()->phone) }}" required oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="08xxxxxxxxxx">
                            <small class="text-muted extra-small ms-2">Nomor ini digunakan admin toko untuk verifikasi saat penyerahan barang.</small>
                        </div>
                    </div>

                    <!-- Payment Method Options (Midtrans Snap) -->
                    <div class="card card-modern p-4 border-0 bg-white shadow-sm">
                        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-credit-card text-primary me-2"></i> Metode Pembayaran Online</h5>

                        <div class="d-flex flex-column gap-3">
                            <label class="card p-3 border border-teal cursor-pointer rounded-4 bg-teal-subtle">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="radio" name="payment_method" value="Midtrans Snap" class="form-check-input" checked>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0 small"><i class="fas fa-shield-alt me-2 text-teal"></i> Midtrans Payment Gateway</h6>
                                        <span class="extra-small text-muted">BCA, Mandiri, BRI, QRIS (Gopay/OVO/ShopeePay/Dana), & Kartu Kredit</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Breakdown -->
                <div class="col-lg-5">
                    <div class="card card-modern p-4 border-0 bg-white shadow-sm sticky-lg-top" style="top: 100px;">
                        <h5 class="fw-extrabold text-dark mb-3">Ringkasan Pembayaran</h5>

                        <div class="d-flex flex-column gap-3 mb-4 max-h-60 overflow-y-auto">
                            @foreach($cart->cartItems as $item)
                                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $item->product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-2" width="45" height="45" style="object-fit: cover;">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-0 extra-small">{{ $item->product->name }}</h6>
                                            <span class="text-muted extra-small">{{ $item->quantity }} x {{ \App\Helpers\Helper::rp($item->unit_price) }}</span>
                                            @if($item->packaging_name)
                                                <span class="badge badge-packaging extra-small d-inline-block mt-1">Kemasan: {{ $item->packaging_name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="fw-bold text-dark small">{{ \App\Helpers\Helper::rp($item->total_price) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Catatan Pengambilan (Opsional)</label>
                            <input type="text" name="notes" class="form-control form-control-sm bg-light rounded-pill px-3 py-2 border-0" placeholder="Contoh: Diambil sore hari sekitar jam 16.00">
                        </div>

                        <!-- Summary Breakdown -->
                        <div class="p-3 bg-light rounded-4 mb-3 border">
                            <div class="d-flex justify-content-between mb-2 small text-secondary">
                                <span>Subtotal Produk:</span>
                                <span class="fw-bold text-dark">{{ \App\Helpers\Helper::rp($subtotal) }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-0 small text-secondary">
                                <span><i class="fas fa-store me-1 text-teal"></i> Metode Pengambilan:</span>
                                <span class="fw-bold text-dark">Ambil di Toko Kartini</span>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold text-dark fs-6">Total Pembayaran:</span>
                            <span class="fw-extrabold fs-4 text-teal">
                                {{ \App\Helpers\Helper::rp($subtotal) }}
                            </span>
                        </div>

                        <button type="submit" class="btn btn-kk-primary w-100 py-3 font-bold fs-6 shadow">
                            <i class="fas fa-check-circle me-2"></i> Lanjut Ke Pembayaran Midtrans
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
