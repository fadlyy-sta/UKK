@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - KlikKartini')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h3 class="fw-extrabold text-dark mb-1"><i class="fas fa-history text-teal me-2"></i> Riwayat Pesanan Saya</h3>
        <span class="text-muted small">Pantau status pesanan dan riwayat transaksi belanja Anda di Toko Kartini</span>
    </div>
</div>

<div class="py-5">
    <div class="container">
        @if($orders->count() === 0)
            <div class="card card-modern p-5 text-center my-4 border-0 bg-white shadow-sm">
                <div class="mb-4 text-muted display-1">
                    <i class="fas fa-box-open text-slate-300"></i>
                </div>
                <h4 class="fw-extrabold text-dark">Belum Ada Pesanan</h4>
                <p class="text-muted small mb-4">Anda belum memiliki transaksi pesanan di KlikKartini.</p>
                <div>
                    <a href="{{ route('products.index') }}" class="btn btn-kk-primary px-4 py-2 font-bold">
                        Mulai Belanja Sembako
                    </a>
                </div>
            </div>
        @else
            <div class="d-flex flex-column gap-4">
                @foreach($orders as $order)
                    <div class="card card-modern p-4 border-0 bg-white shadow-sm">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom pb-3 mb-3">
                            <div>
                                <span class="text-muted extra-small d-block font-bold">NOMOR INVOICE</span>
                                <strong class="text-teal fs-5">{{ $order->invoice_number }}</strong>
                                <span class="text-muted extra-small ms-2">• {{ \App\Helpers\Helper::tgl_indo($order->created_at, true) }}</span>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                {!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-kk-outline btn-sm rounded-pill px-3 font-semibold">
                                    Detail Pesanan <i class="fas fa-chevron-right ms-1 extra-small"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Readable Status Description Banner -->
                        <div class="p-3 mb-3 rounded-4 bg-light border-0 d-flex align-items-center gap-2">
                            <i class="fas fa-info-circle text-primary extra-small"></i>
                            <span class="small text-dark font-semibold">{{ \App\Helpers\Helper::orderStatusDescription($order->status) }}</span>
                        </div>

                        <!-- Order Products Summary -->
                        <div class="row g-3 align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex flex-column gap-2">
                                    @foreach($order->orderItems->take(2) as $item)
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $item->product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="50" height="50" style="object-fit: cover;">
                                            <div>
                                                <h6 class="fw-bold text-dark mb-0 small">{{ $item->product_name }}</h6>
                                                <span class="text-muted extra-small">{{ $item->quantity }} Pcs x {{ \App\Helpers\Helper::rp($item->price) }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if($order->orderItems->count() > 2)
                                        <span class="text-muted extra-small">+ {{ $order->orderItems->count() - 2 }} produk lainnya</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4 text-md-end border-start-md pt-3 pt-md-0">
                                <span class="text-muted extra-small d-block font-bold">TOTAL PEMBAYARAN</span>
                                <span class="display-6 fs-4 fw-extrabold text-teal d-block mb-2">
                                    {{ \App\Helpers\Helper::rp($order->grand_total) }}
                                </span>

                                <!-- Confirmation Button if Status is Dikirim / Diproses / Siap Diambil -->
                                @if(in_array($order->status, ['Dikirim', 'Diproses', 'Siap Diambil']) && !$order->received_at)
                                    <button type="button" class="btn btn-kk-primary btn-sm rounded-pill font-bold px-3 py-2 text-white shadow-sm" onclick="confirmOrderReceipt('{{ $order->id }}', '{{ $order->invoice_number }}')">
                                        <i class="fas fa-check-circle me-1"></i> Pesanan Sudah Diterima
                                    </button>

                                    <!-- Hidden Form -->
                                    <form id="confirm-form-{{ $order->id }}" action="{{ route('orders.confirmReceived', $order->id) }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                @elseif($order->received_at)
                                    <span class="badge bg-teal-subtle text-teal border border-teal-subtle px-3 py-2 rounded-pill extra-small d-inline-block">
                                        <i class="fas fa-check-double me-1"></i> Dikonfirmasi {{ \App\Helpers\Helper::tgl_indo($order->received_at, true) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmOrderReceipt(orderId, invoiceNumber) {
        Swal.fire({
            title: 'Konfirmasi Pesanan Diterima?',
            text: 'Apakah pesanan ' + invoiceNumber + ' sudah benar-benar Anda terima dengan kondisi baik?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0D9488',
            cancelButtonColor: '#64748B',
            confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Pesanan Sudah Diterima',
            cancelButtonText: 'Belum',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('confirm-form-' + orderId).submit();
            }
        });
    }
</script>
@endsection
