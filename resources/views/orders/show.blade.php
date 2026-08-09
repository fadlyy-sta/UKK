@extends('layouts.app')

@section('title', 'Detail Invoice ' . $order->invoice_number . ' - KlikKartini')

@section('content')
<div class="py-3 bg-light border-bottom">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <h4 class="fw-bold text-dark mb-0"><i class="fas fa-file-invoice text-success me-2"></i> Invoice {{ $order->invoice_number }}</h4>
            {!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}
        </div>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Order & Payment Info -->
            <div class="col-lg-8">
                <!-- Order Items Card -->
                <div class="card card-modern p-4 mb-4">
                    <h5 class="fw-bold text-dark mb-3">Daftar Barang Belanjaan</h5>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-secondary small">
                                    <th>Produk</th>
                                    <th class="text-center">Harga Unit</th>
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
                                                    <h6 class="fw-bold text-dark mb-0 small">{{ $item->product_name }}</h6>
                                                    <span class="text-muted extra-small">{{ $item->weight_grams }} gram</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center small">{{ \App\Helpers\Helper::rp($item->product_price) }}</td>
                                        <td class="text-center fw-bold">{{ $item->quantity }}</td>
                                        <td class="text-end fw-bold text-dark">{{ \App\Helpers\Helper::rp($item->subtotal) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Shipping Address Card -->
                <div class="card card-modern p-4">
                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i> Detail Pengiriman</h5>

                    <div class="row g-3 small">
                        <div class="col-md-6">
                            <span class="text-muted d-block">Penerima:</span>
                            <strong class="text-dark">{{ $order->recipient_name }}</strong> ({{ $order->recipient_phone }})
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block">Nomor Resi / Kurir:</span>
                            <strong class="text-success">{{ $order->tracking_number ?? 'Sedang Diproses Kurir Toko' }}</strong>
                        </div>
                        <div class="col-12">
                            <span class="text-muted d-block">Alamat Lengkap:</span>
                            <span class="text-dark">{{ $order->full_address }}</span>
                        </div>
                        @if($order->notes)
                            <div class="col-12">
                                <span class="text-muted d-block">Catatan Tambahan:</span>
                                <span class="text-dark fst-italic">"{{ $order->notes }}"</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Summary & Upload Payment Card -->
            <div class="col-lg-4">
                <div class="card card-modern p-4 mb-4 sticky-lg-top" style="top: 90px;">
                    <h5 class="fw-bold text-dark mb-3">Rincian Pembayaran</h5>

                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                        <span>Subtotal Produk</span>
                        <span class="fw-semibold text-dark">{{ \App\Helpers\Helper::rp($order->subtotal) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                        <span>Biaya Pengiriman</span>
                        <span class="fw-semibold text-dark">{{ \App\Helpers\Helper::rp($order->shipping_cost) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 small text-secondary">
                        <span>Metode Pembayaran</span>
                        <span class="fw-bold text-primary">{{ $order->payment_method }}</span>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold text-dark">Grand Total</span>
                        <span class="fw-extrabold fs-4 text-success">{{ \App\Helpers\Helper::rp($order->grand_total) }}</span>
                    </div>

                    <!-- Payment Proof Upload Form for Bank Transfer -->
                    @if($order->status === 'Menunggu Pembayaran' && $order->payment_method !== 'COD')
                        <div class="alert alert-warning rounded-3 small mb-3">
                            <i class="fas fa-exclamation-triangle me-1"></i> Silakan selesaikan transfer bank ke <strong>BCA 123-456-7890 (PT KlikKartini)</strong> senilai <strong>{{ \App\Helpers\Helper::rp($order->grand_total) }}</strong> dan unggah buktinya di bawah.
                        </div>

                        <form action="{{ route('orders.uploadPayment', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-dark">Unggah Foto Bukti Transfer</label>
                                <input type="file" name="proof_of_payment" class="form-control form-control-sm" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-kk-primary w-100 py-2 fw-bold">
                                <i class="fas fa-upload me-2"></i> Unggah Bukti Bayar
                            </button>
                        </form>
                    @elseif($order->payment && $order->payment->proof_of_payment)
                        <div class="text-center pt-2">
                            <span class="badge bg-success-subtle text-success mb-2">Bukti Pembayaran Terunggah</span>
                            <div>
                                <a href="{{ $order->payment->proof_of_payment }}" target="_blank">
                                    <img src="{{ $order->payment->proof_of_payment }}" class="img-thumbnail rounded-3" style="max-height: 150px;">
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
