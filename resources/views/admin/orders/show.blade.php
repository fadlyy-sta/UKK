@extends('layouts.admin')

@section('title', 'Detail Order ' . $order->invoice_number . ' - KlikKartini Backoffice')
@section('page_title', 'Detail Transaksi Invoice')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <!-- Order Items Card -->
        <div class="card card-admin p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0">{{ $order->invoice_number }}</h5>
                    <span class="text-muted extra-small">Tanggal Transaksi: {{ \App\Helpers\Helper::tgl_indo($order->created_at, true) }}</span>
                </div>
                {!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>Nama Barang</th>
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
                                        <img src="{{ $item->product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="45" height="45" style="object-fit: cover;">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-0 small">{{ $item->product_name }}</h6>
                                            <span class="text-muted extra-small">{{ $item->weight_grams }}g</span>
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

        <!-- Recipient & Address Info -->
        <div class="card card-admin p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-truck text-success me-2"></i> Info Alamat & Pengiriman</h5>

            <div class="row g-3 small">
                <div class="col-md-6">
                    <span class="text-muted d-block">Nama Pembeli / Penerima:</span>
                    <strong class="text-dark">{{ $order->recipient_name }}</strong> ({{ $order->recipient_phone }})
                </div>
                <div class="col-md-6">
                    <span class="text-muted d-block">Metode Pembayaran:</span>
                    <strong class="text-primary">{{ $order->payment_method }}</strong>
                </div>
                <div class="col-12">
                    <span class="text-muted d-block">Alamat Pengiriman Lengkap:</span>
                    <span class="text-dark">{{ $order->full_address }}</span>
                </div>
                @if($order->notes)
                    <div class="col-12">
                        <span class="text-muted d-block">Catatan Pembeli:</span>
                        <span class="text-dark fst-italic">"{{ $order->notes }}"</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Sidebar Action & Payment Proof -->
    <div class="col-lg-4">
        <!-- Update Status & Resi Form -->
        <div class="card card-admin p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-tasks text-primary me-2"></i> Update Status Pesanan</h5>

            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Pilih Status Baru</label>
                    <select name="status" class="form-select bg-light">
                        <option value="Menunggu Pembayaran" {{ $order->status == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                        <option value="Diproses" {{ $order->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="Dikemas" {{ $order->status == 'Dikemas' ? 'selected' : '' }}>Dikemas</option>
                        <option value="Dikirim" {{ $order->status == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                        <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ $order->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Nomor Resi / No. Kurir (Opsional)</label>
                    <input type="text" name="tracking_number" class="form-control bg-light" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: KK-RESI-987123">
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="fas fa-save me-1"></i> Perbarui Status Order
                </button>
            </form>
        </div>

        <!-- Payment Proof Viewer -->
        @if($order->payment && $order->payment->proof_of_payment)
            <div class="card card-admin p-4">
                <h5 class="fw-bold text-dark mb-3"><i class="fas fa-file-image text-warning me-2"></i> Bukti Pembayaran</h5>
                <div class="text-center">
                    <a href="{{ $order->payment->proof_of_payment }}" target="_blank">
                        <img src="{{ $order->payment->proof_of_payment }}" class="img-fluid rounded-3 border mb-2" style="max-height: 200px;">
                    </a>
                    <span class="text-muted extra-small d-block">Klik gambar untuk melihat ukuran penuh</span>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
