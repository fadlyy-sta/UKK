@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->invoice_number . ' - KlikKartini')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <a href="{{ route('orders.index') }}" class="text-teal text-decoration-none small font-semibold">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat Pesanan
                </a>
                <h3 class="fw-extrabold text-dark mb-0 mt-1">Pesanan {{ $order->invoice_number }}</h3>
            </div>
            <div>
                {!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}
            </div>
        </div>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <!-- Readable Status Banner -->
        <div class="card card-modern p-4 mb-4 bg-white border-start border-4 {{ in_array($order->status, ['Diproses', 'Siap Diambil', 'Sudah Diambil', 'Selesai']) ? 'border-teal' : 'border-warning' }}">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 rounded-circle fs-3 {{ in_array($order->status, ['Diproses', 'Siap Diambil', 'Sudah Diambil', 'Selesai']) ? 'bg-teal-subtle text-teal' : 'bg-warning-subtle text-warning' }}">
                    @if($order->status === 'Menunggu Pembayaran')
                        <i class="fas fa-clock"></i>
                    @elseif($order->status === 'Diproses')
                        <i class="fas fa-sync-alt fa-spin text-info"></i>
                    @elseif($order->status === 'Siap Diambil')
                        <i class="fas fa-store text-teal"></i>
                    @elseif(in_array($order->status, ['Sudah Diambil', 'Selesai']))
                        <i class="fas fa-check-circle text-teal"></i>
                    @else
                        <i class="fas fa-info-circle text-secondary"></i>
                    @endif
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-1">
                        Status Pesanan: {{ $order->status }}
                        @if($order->payment && $order->payment->payment_status === 'paid')
                            <span class="badge bg-teal ms-2 fs-6">Pembayaran Berhasil</span>
                        @endif
                    </h5>
                    <p class="text-slate-600 small mb-0">{{ \App\Helpers\Helper::orderStatusDescription($order->status) }}</p>
                </div>
            </div>
        </div>

        <!-- SPECIAL PICKUP INSTRUCTION BANNER WHEN READY FOR PICKUP -->
        @if($order->status === 'Siap Diambil')
            <div class="alert alert-success rounded-4 p-4 mb-4 shadow-sm border-0 d-flex align-items-center gap-3 bg-teal-subtle">
                <i class="fas fa-store fs-1 text-teal"></i>
                <div>
                    <h5 class="fw-extrabold text-teal mb-1">🏪 PESANAN ANDA SIAP DIAMBIL DI TOKO KARTINI!</h5>
                    <p class="small text-dark mb-2">
                        Pesanan Anda sudah selesai disiapkan. Silakan datang ke lokasi Toko Kartini dan tunjukkan <strong>No. Invoice {{ $order->invoice_number }}</strong> kepada kasir/admin toko.
                    </p>
                    <div class="bg-white p-2 rounded-3 border extra-small text-secondary">
                        <strong>Lokasi Toko:</strong> Toko Kartini, Genuk, Semarang 50117
                    </div>
                </div>
            </div>
        @endif

        <!-- Confirmation Banner if Received / Picked Up -->
        @if(in_array($order->status, ['Sudah Diambil', 'Selesai']) || $order->received_at)
            <div class="alert alert-success rounded-4 p-4 mb-4 shadow-sm d-flex align-items-center gap-3">
                <i class="fas fa-check-circle fs-1 text-teal"></i>
                <div>
                    <h6 class="fw-bold mb-1">Pesanan Telah Berhasil Diambil</h6>
                    <span class="small">Terima kasih telah berbelanja di Toko Kartini! Pesanan Anda telah diambil dan diserahkan pada <strong>{{ \App\Helpers\Helper::tgl_indo($order->received_at ?? $order->updated_at, true) }}</strong>.</span>
                </div>
            </div>
        @endif

        <div class="row g-4">
            <!-- Left Info: Items & Pickup Info -->
            <div class="col-lg-8">
                <!-- Products Card -->
                <div class="card card-modern p-4 mb-4 border-0 bg-white shadow-sm">
                    <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">Rincian Barang Belanjaan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-secondary small font-bold text-uppercase">
                                    <th>Produk</th>
                                    <th class="text-end">Harga Unit</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $item->product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="50" height="50" style="object-fit: cover;">
                                                <div>
                                                    <strong class="text-dark d-block small">{{ $item->product_name }}</strong>
                                                    @if($item->packaging_name)
                                                        <span class="badge badge-packaging extra-small">Kemasan: {{ $item->packaging_name }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end small">{{ \App\Helpers\Helper::rp($item->price) }}</td>
                                        <td class="text-center fw-bold small">{{ $item->quantity }} {{ $item->packaging_name ?? 'Pcs' }}</td>
                                        <td class="text-end fw-bold text-teal small">{{ \App\Helpers\Helper::rp($item->subtotal) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pickup Store Location Map Card -->
                <div class="card card-modern p-4 mb-4 border-start border-4 {{ $order->status === 'Siap Diambil' ? 'border-teal shadow-lg' : 'border-teal' }} bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h5 class="fw-bold text-dark mb-0"><i class="fas fa-map-marked-alt text-teal me-2"></i> 📍 Lokasi Pengambilan Pesanan (Toko Kartini)</h5>
                        @if($order->status === 'Siap Diambil')
                            <span class="badge bg-teal text-white px-3 py-1 font-semibold">
                                <i class="fas fa-check-circle me-1"></i> SIAP DIAMBIL SEKARANG
                            </span>
                        @endif
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <strong class="text-dark d-block mb-1 fs-6"><i class="fas fa-building text-teal me-2"></i> Toko Kartini</strong>
                            <p class="text-secondary small mb-2">
                                Toko Kartini, Genuk, Kota Semarang, Jawa Tengah 50117
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-light text-teal border border-teal extra-small">
                                    <i class="fas fa-clock me-1"></i> Buka 07:00 - 21:00 WIB
                                </span>
                                <span class="badge bg-light text-primary border border-primary extra-small">
                                    <i class="fas fa-user-check me-1"></i> Pengambil: {{ $order->recipient_name }} ({{ $order->recipient_phone }})
                                </span>
                            </div>
                        </div>

                        <div class="col-md-5 d-flex align-items-center">
                            <a href="https://maps.google.com/?q=-6.961364899564943,110.46898666955299" target="_blank" class="btn btn-kk-primary w-100 py-3 font-bold shadow-sm">
                                <i class="fas fa-compass me-2"></i> 🧭 Buka di Google Maps
                            </a>
                        </div>
                    </div>

                    <!-- Google Maps Embed Frame -->
                    <div class="rounded-4 overflow-hidden border shadow-sm" style="height: 280px; width: 100%;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d990.1014483219847!2d110.46898666955299!3d-6.961364899564943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70f32643a8fb05%3A0xe897762c59ecbbed!2sToko%20Kartini!5e0!3m2!1sid!2sid!4v1787978128370!5m2!1sid!2sid" width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>
            </div>

            <!-- Right Info: Payment Details & Midtrans -->
            <div class="col-lg-4">
                <div class="card card-modern p-4 bg-white border-0 shadow-sm mb-4">
                    <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">Rincian Pembayaran</h5>
                    
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-secondary">Subtotal Produk:</span>
                        <span class="fw-bold text-dark">{{ \App\Helpers\Helper::rp($order->subtotal) }}</span>
                    </div>

                    <div class="d-flex justify-content-between pt-3 border-top mb-4 fs-5 fw-extrabold text-dark">
                        <span>Total Bayar:</span>
                        <span class="text-teal">{{ \App\Helpers\Helper::rp($order->grand_total) }}</span>
                    </div>

                    <!-- Payment Info Details if Paid -->
                    @if($order->payment)
                        <div class="p-3 bg-light rounded-4 border mb-3 small">
                            <span class="text-muted extra-small d-block font-bold mb-1">METODE PEMBAYARAN</span>
                            <strong class="text-dark d-block mb-2"><i class="fas fa-credit-card me-1 text-teal"></i> {{ $order->payment->payment_method }}</strong>
                            <span class="text-muted extra-small d-block font-bold mb-1">STATUS PEMBAYARAN</span>
                            <span class="badge {{ $order->payment->payment_status === 'paid' ? 'bg-teal text-white' : 'bg-warning text-dark' }} px-3 py-1 font-semibold">
                                {{ strtoupper($order->payment->payment_status === 'paid' ? 'PEMBAYARAN BERHASIL' : $order->payment->payment_status) }}
                            </span>
                            @if($order->payment->paid_at)
                                <span class="text-muted extra-small d-block mt-2">DIBAYAR PADA: {{ \App\Helpers\Helper::tgl_indo($order->payment->paid_at, true) }}</span>
                            @endif
                        </div>
                    @endif

                    <!-- MIDTRANS SNAP PAYMENT BUTTON (FOR PENDING ORDERS) -->
                    @if($order->status === 'Menunggu Pembayaran')
                        <div class="bg-light p-3 rounded-4 border mb-3">
                            <h6 class="fw-bold text-dark mb-2 small"><i class="fas fa-shield-alt text-teal me-1"></i> Pembayaran Instan Midtrans</h6>
                            <p class="text-muted extra-small mb-3">Bayar via Transfer Bank, QRIS (Gopay/OVO/ShopeePay/Dana), atau Kartu Kredit melalui Midtrans Payment Gateway.</p>

                            <button type="button" id="pay-button" class="btn btn-kk-primary w-100 py-3 font-bold fs-6 shadow-sm mb-2" onclick="payWithMidtrans()">
                                <i class="fas fa-lock me-2"></i> Bayar Sekarang (Midtrans Snap)
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 🏆 MODERN PAYMENT SUCCESS MODAL (Task 3 Requirement) -->
@if(session('payment_success') || request('payment_success') == '1' || ($order->payment && $order->payment->payment_status === 'paid' && !session('has_seen_success_' . $order->id)))
    @php
        session(['has_seen_success_' . $order->id => true]);
    @endphp
    <div class="modal fade show d-block" id="paymentSuccessModal" tabindex="-1" style="background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(8px);" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 rounded-5 shadow-2xl p-4 text-center bg-white animate-scale-up">
                <!-- Checkmark Animated Badge -->
                <div class="mx-auto mb-3 bg-teal-subtle text-teal rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px;">
                    <i class="fas fa-check-circle fs-1 text-teal"></i>
                </div>

                <h4 class="fw-extrabold text-dark mb-1">Pembayaran Berhasil!</h4>
                <p class="text-muted small mb-4">Terima kasih! Pembayaran Anda telah berhasil kami terima.</p>

                <!-- Order Details Card -->
                <div class="p-3 bg-light rounded-4 border text-start mb-4 extra-small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Nomor Pesanan:</span>
                        <strong class="text-dark">{{ $order->invoice_number }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Pembayaran:</span>
                        <strong class="text-teal font-extrabold fs-6">{{ \App\Helpers\Helper::rp($order->grand_total) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Status:</span>
                        <span class="badge bg-teal text-white rounded-pill px-3 py-1 font-semibold">
                            <i class="fas fa-check-circle me-1"></i> Pembayaran Berhasil
                        </span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-kk-primary w-100 py-3 font-bold rounded-pill shadow-sm" onclick="closeSuccessModal()">
                        <i class="fas fa-file-invoice me-2"></i> Lihat Pesanan Saya
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-kk-outline w-100 py-2.5 font-semibold rounded-pill" onclick="closeSuccessModal()">
                        <i class="fas fa-shopping-bag me-2"></i> Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
    function closeSuccessModal() {
        let el = document.getElementById('paymentSuccessModal');
        if (el) el.remove();
    }

    function payWithMidtrans() {
        if (typeof snap === 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Midtrans Snap Belum Siap',
                text: 'Silakan refresh halaman Anda dan coba kembali.',
                confirmButtonColor: '#0D9488'
            });
            return;
        }

        const initialToken = "{{ $snapToken }}";
        if (initialToken) {
            triggerSnap(initialToken);
        } else {
            fetch("{{ route('orders.snapToken', $order->id) }}")
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' && data.snap_token) {
                        triggerSnap(data.snap_token);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Memuat Token',
                            text: data.message || 'Tidak dapat memproses token pembayaran Midtrans.',
                            confirmButtonColor: '#0D9488'
                        });
                    }
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error Koneksi',
                        text: 'Terjadi kesalahan saat menghubungkan ke Server.',
                        confirmButtonColor: '#0D9488'
                    });
                });
        }
    }

    function triggerSnap(token) {
        snap.pay(token, {
            onSuccess: function(result) {
                window.location.href = "{{ route('orders.show', $order->id) }}?payment_success=1";
            },
            onPending: function(result) {
                Swal.fire({
                    icon: 'info',
                    title: 'Menunggu Pembayaran',
                    text: 'Silakan selesaikan instruksi pembayaran Anda sesuai petunjuk Midtrans.',
                    confirmButtonColor: '#0D9488',
                    customClass: { popup: 'rounded-4' }
                }).then(() => {
                    window.location.href = "{{ route('orders.show', $order->id) }}";
                });
            },
            onError: function(result) {
                Swal.fire({
                    icon: 'error',
                    title: 'Pembayaran Gagal',
                    text: 'Transaksi pembayaran ditolak atau gagal diproses.',
                    confirmButtonColor: '#0D9488',
                    customClass: { popup: 'rounded-4' }
                }).then(() => {
                    window.location.href = "{{ route('orders.show', $order->id) }}";
                });
            },
            onClose: function() {
                console.log('Customer closed Midtrans Snap popup without completing payment');
            }
        });
    }
</script>
@endsection
