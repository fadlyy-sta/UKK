@extends('layouts.app')

@section('title', 'Checkout Pesanan - KlikKartini')

@section('content')
<div class="py-3 bg-light border-bottom">
    <div class="container">
        <h4 class="fw-bold text-dark mb-0"><i class="fas fa-cash-register text-success me-2"></i> Checkout Pesanan</h4>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
            @csrf
            <div class="row g-4">
                <!-- Delivery & Recipient Details -->
                <div class="col-lg-7">
                    <!-- Address Card -->
                    <div class="card card-modern p-4 mb-4">
                        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i> Alamat Pengiriman</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Nama Penerima</label>
                            <input type="text" name="recipient_name" class="form-control bg-light" value="{{ old('recipient_name', Auth::user()->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Nomor Telepon / WA Penerima</label>
                            <input type="text" name="recipient_phone" class="form-control bg-light" value="{{ old('recipient_phone', Auth::user()->phone) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Alamat Lengkap Pengiriman</label>
                            <textarea name="full_address" class="form-control bg-light" rows="3" required placeholder="Jalan, RT/RW, Kecamatan, Kota, Kode Pos...">{{ old('full_address', $primaryAddress->full_address ?? '') }}</textarea>
                        </div>
                    </div>

                    <!-- Shipping Method Options -->
                    <div class="card card-modern p-4 mb-4">
                        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-truck text-success me-2"></i> Layanan Pengiriman</h5>

                        <div class="d-flex flex-column gap-3">
                            @foreach($shippingOptions as $key => $option)
                                <label class="card p-3 border cursor-pointer hover-border-success rounded-3">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-3">
                                            <input type="radio" name="shipping_service" value="{{ $key }}" class="form-check-input" {{ $loop->first ? 'checked' : '' }} onchange="updateGrandTotal({{ $option['cost'] }})">
                                            <div>
                                                <h6 class="fw-bold text-dark mb-0 small">{{ $option['name'] }}</h6>
                                                <span class="extra-small text-muted">{{ $option['desc'] }}</span>
                                            </div>
                                        </div>
                                        <span class="fw-bold text-success">{{ \App\Helpers\Helper::rp($option['cost']) }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Payment Method Options -->
                    <div class="card card-modern p-4">
                        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-credit-card text-primary me-2"></i> Metode Pembayaran</h5>

                        <div class="d-flex flex-column gap-3">
                            <label class="card p-3 border cursor-pointer hover-border-success rounded-3">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="radio" name="payment_method" value="Transfer Bank BCA" class="form-check-input" checked>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0 small"><i class="fas fa-university me-2 text-primary"></i> Transfer Bank BCA</h6>
                                        <span class="extra-small text-muted">No. Rekening: 123-456-7890 (a.n PT KlikKartini Indonesia)</span>
                                    </div>
                                </div>
                            </label>

                            <label class="card p-3 border cursor-pointer hover-border-success rounded-3">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="radio" name="payment_method" value="QRIS" class="form-check-input">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0 small"><i class="fas fa-qrcode me-2 text-success"></i> QRIS (Gopay / OVO / Dana / ShopeePay)</h6>
                                        <span class="extra-small text-muted">Scan instan bebas biaya admin</span>
                                    </div>
                                </div>
                            </label>

                            <label class="card p-3 border cursor-pointer hover-border-success rounded-3">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="radio" name="payment_method" value="COD" class="form-check-input">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0 small"><i class="fas fa-hand-holding-usd me-2 text-warning"></i> COD (Bayar Cash di Tempat)</h6>
                                        <span class="extra-small text-muted">Bayar tunai ke kurir saat barang sampai</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Breakdown -->
                <div class="col-lg-5">
                    <div class="card card-modern p-4 sticky-lg-top" style="top: 90px;">
                        <h5 class="fw-bold text-dark mb-3">Item Pesanan</h5>

                        <div class="d-flex flex-column gap-3 mb-4 max-h-60 overflow-y-auto">
                            @foreach($cart->cartItems as $item)
                                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $item->product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-2" width="45" height="45" style="object-fit: cover;">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-0 extra-small">{{ $item->product->name }}</h6>
                                            <span class="text-muted extra-small">{{ $item->quantity }} x {{ \App\Helpers\Helper::rp($item->unit_price) }}</span>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-dark small">{{ \App\Helpers\Helper::rp($item->total_price) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Catatan Pesanan (Opsional)</label>
                            <input type="text" name="notes" class="form-control form-control-sm bg-light" placeholder="Contoh: Titipkan di satpam jika rumah kosong">
                        </div>

                        <div class="d-flex justify-content-between mb-2 small text-secondary">
                            <span>Subtotal Produk</span>
                            <span class="fw-semibold text-dark">{{ \App\Helpers\Helper::rp($cart->total_price) }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2 small text-secondary">
                            <span>Biaya Pengiriman</span>
                            <span id="shippingCostLabel" class="fw-semibold text-dark">{{ \App\Helpers\Helper::rp(10000) }}</span>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold text-dark">Total Pembayaran</span>
                            <span id="grandTotalLabel" class="fw-extrabold fs-4 text-success">
                                {{ \App\Helpers\Helper::rp($cart->total_price + 10000) }}
                            </span>
                        </div>

                        <button type="submit" class="btn btn-kk-primary w-100 py-3 fw-bold fs-6 shadow">
                            <i class="fas fa-check-circle me-2"></i> Buat Pesanan Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const subtotal = {{ $cart->total_price }};

    function updateGrandTotal(shippingCost) {
        const grandTotal = subtotal + shippingCost;
        
        document.getElementById('shippingCostLabel').innerText = 'Rp ' + shippingCost.toLocaleString('id-ID');
        document.getElementById('grandTotalLabel').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }
</script>
@endsection
