@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->invoice_number . ' - KlikKartini Backoffice')
@section('page_title', 'Detail Pesanan')

@section('content')
<div class="card card-admin p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom pb-3 mb-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-2">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
            <h4 class="fw-bold text-dark mb-0">Pesanan Invoice: <span class="text-success">{{ $order->invoice_number }}</span></h4>
        </div>
        <div>
            {!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}
        </div>
    </div>

    <!-- Confirmation Banner if Picked Up / Received -->
    @if(in_array($order->status, ['Sudah Diambil', 'Selesai']) || $order->received_at)
        <div class="alert alert-success rounded-4 p-3 mb-4 d-flex align-items-center gap-3">
            <i class="fas fa-user-check fs-2 text-success"></i>
            <div>
                <strong class="d-block">Pesanan Telah Diserahkan & Diambil Pelanggan</strong>
                <span class="small">Pesanan telah berhasil diserahkan kepada pelanggan pada <strong>{{ \App\Helpers\Helper::tgl_indo($order->received_at ?? $order->updated_at, true) }}</strong>.</span>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Order Items Table -->
        <div class="col-lg-8">
            <div class="card p-3 border rounded-4 mb-4">
                <h6 class="fw-bold text-dark mb-3">Item Pesanan</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small">
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>
                                        <strong class="text-dark small d-block">{{ $item->product_name }}</strong>
                                        @if($item->packaging_name)
                                            <span class="badge bg-light text-success border border-success extra-small">Kemasan: {{ $item->packaging_name }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end small">{{ \App\Helpers\Helper::rp($item->price) }}</td>
                                    <td class="text-center fw-bold small">{{ $item->quantity }} {{ $item->packaging_name ?? 'Pcs' }}</td>
                                    <td class="text-end fw-bold text-success small">{{ \App\Helpers\Helper::rp($item->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recipient & Address -->
            <div class="card p-3 border rounded-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-store text-success me-2"></i> Informasi Pengambil Pesanan</h6>
                <div class="row g-3 small">
                    <div class="col-md-6">
                        <span class="text-muted d-block extra-small">NAMA PEMENGAMBIL</span>
                        <strong class="text-dark fs-6 d-block">{{ $order->recipient_name }}</strong>
                        <span class="text-secondary">{{ $order->recipient_phone }}</span>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted d-block extra-small">METODE PENERIMAAN</span>
                        <span class="badge bg-success-subtle text-success border border-success fw-bold px-2 py-1">
                            <i class="fas fa-shopping-bag me-1"></i> AMBIL LANGSUNG DI TOKO (PICKUP)
                        </span>
                        <span class="text-muted d-block extra-small mt-1">Ongkos Kirim: Rp 0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info & Update Status -->
        <div class="col-lg-4">
            <!-- Quick Action Buttons -->
            @if($order->status === 'Diproses')
                <div class="card p-3 border border-success rounded-4 bg-success-subtle mb-4">
                    <h6 class="fw-bold text-success mb-2"><i class="fas fa-box-open me-1"></i> Proses Penyiapan Pesanan</h6>
                    <p class="extra-small text-secondary mb-3">Barang telah disiapkan dan dikemas? Ubah status ke <strong>Siap Diambil</strong> agar pelanggan dapat mengambil ke toko.</p>
                    
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="Siap Diambil">
                        <button type="submit" class="btn btn-success w-100 fw-bold py-2 rounded-3 shadow-sm">
                            <i class="fas fa-store me-1"></i> Tandai Siap Diambil
                        </button>
                    </form>
                </div>
            @elseif($order->status === 'Siap Diambil')
                <div class="card p-3 border border-primary rounded-4 bg-primary-subtle mb-4">
                    <h6 class="fw-bold text-primary mb-2"><i class="fas fa-hand-holding-box me-1"></i> Penyerahan Pesanan Ke Pelanggan</h6>
                    <p class="extra-small text-secondary mb-3">Pelanggan telah datang ke toko dan mengambil pesanan? Konfirmasi penyerahan barang di bawah ini.</p>
                    
                    <form id="handoverForm" action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="Sudah Diambil">
                        <button type="button" class="btn btn-primary w-100 fw-bold py-2 rounded-3 shadow-sm" onclick="confirmHandover()">
                            <i class="fas fa-check-circle me-1"></i> Tandai Sudah Diambil
                        </button>
                    </form>
                </div>
            @endif

            <div class="card p-3 border rounded-4 bg-light mb-4">
                <h6 class="fw-bold text-dark mb-3">Ubah Status Pesanan</h6>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Status Baru</label>
                        <select name="status" class="form-select bg-white" required>
                            <option value="Menunggu Pembayaran" {{ $order->status == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="Diproses" {{ $order->status == 'Diproses' ? 'selected' : '' }}>Diproses (Sedang Disiapkan Toko)</option>
                            <option value="Siap Diambil" {{ $order->status == 'Siap Diambil' ? 'selected' : '' }}>Siap Diambil (Pesanan Siap di Toko)</option>
                            <option value="Sudah Diambil" {{ in_array($order->status, ['Sudah Diambil', 'Selesai']) ? 'selected' : '' }}>Sudah Diambil (Pesanan Selesai)</option>
                            <option value="Dibatalkan" {{ $order->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                        <i class="fas fa-save me-1"></i> Update Status Pesanan
                    </button>
                </form>
            </div>

            <!-- Payment Proof Box if Available -->
            @if($order->payment)
                <div class="card p-3 border rounded-4">
                    <h6 class="fw-bold text-dark mb-2">Bukti / Metode Pembayaran Pelanggan</h6>
                    <div class="small text-muted mb-2">
                        Metode: <strong>{{ $order->payment->payment_method }}</strong><br>
                        Status: <strong>{{ strtoupper($order->payment->payment_status) }}</strong><br>
                        Nominal: <strong>{{ \App\Helpers\Helper::rp($order->payment->amount) }}</strong>
                    </div>

                    @if($order->payment->proof_path)
                        <a href="{{ $order->payment->proof_path }}" target="_blank">
                            <img src="{{ $order->payment->proof_path }}" class="img-fluid rounded-3 border" style="max-height: 200px; width: 100%; object-fit: cover;">
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmHandover() {
        Swal.fire({
            title: 'Konfirmasi Penyerahan Pesanan?',
            text: 'Pastikan pesanan invoice {{ $order->invoice_number }} telah benar-benar diserahkan kepada pelanggan {{ $order->recipient_name }}.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            cancelButtonColor: '#64748B',
            confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Pesanan Sudah Diserahkan',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('handoverForm').submit();
            }
        });
    }
</script>
@endsection
