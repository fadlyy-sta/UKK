@extends('layouts.app')

@section('title', 'Riwayat Pesanan - KlikKartini')

@section('content')
<div class="py-3 bg-light border-bottom">
    <div class="container">
        <h4 class="fw-bold text-dark mb-0"><i class="fas fa-receipt text-success me-2"></i> Riwayat Pesanan Saya</h4>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <!-- Status Filter Tabs -->
        <div class="d-flex overflow-x-auto gap-2 mb-4 pb-2">
            @php
                $statusTabs = ['Semua', 'Menunggu Pembayaran', 'Diproses', 'Dikemas', 'Dikirim', 'Selesai', 'Dibatalkan'];
                $currentStatus = request('status', 'Semua');
            @endphp
            @foreach($statusTabs as $tab)
                <a href="{{ route('orders.index', ['status' => $tab]) }}" class="btn btn-sm rounded-pill px-3 fw-semibold text-nowrap {{ $currentStatus == $tab ? 'btn-success' : 'btn-light border text-dark' }}">
                    {{ $tab }}
                </a>
            @endforeach
        </div>

        @if($orders->count() > 0)
            <div class="d-flex flex-column gap-3">
                @foreach($orders as $order)
                    <div class="card card-modern p-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3 pb-3 border-bottom">
                            <div>
                                <span class="fw-bold text-dark me-2">{{ $order->invoice_number }}</span>
                                <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i> {{ \App\Helpers\Helper::tgl_indo($order->created_at, true) }}</small>
                            </div>
                            <div>
                                {!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}
                            </div>
                        </div>

                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <div class="d-flex flex-column gap-2">
                                    @foreach($order->orderItems->take(2) as $item)
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $item->product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="50" height="50" style="object-fit: cover;">
                                            <div>
                                                <h6 class="fw-bold text-dark mb-0 small">{{ $item->product_name }}</h6>
                                                <span class="text-muted extra-small">{{ $item->quantity }} Pcs x {{ \App\Helpers\Helper::rp($item->product_price) }}</span>
                                            </div>
                                        </div>
                                    @endforeach

                                    @if($order->orderItems->count() > 2)
                                        <small class="text-muted fst-italic">+{{ $order->orderItems->count() - 2 }} barang lainnya...</small>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4 text-md-end border-start-md">
                                <div class="extra-small text-muted mb-1">Total Pembayaran</div>
                                <div class="fw-extrabold fs-5 text-success mb-3">{{ \App\Helpers\Helper::rp($order->grand_total) }}</div>
                                
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-kk-outline btn-sm px-3 fw-bold">
                                    Detail Invoice <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="card card-modern p-5 text-center my-3">
                <i class="fas fa-box-open fs-1 text-muted mb-3"></i>
                <h4 class="fw-bold text-dark mb-2">Belum Ada Pesanan</h4>
                <p class="text-muted small mb-4">Anda belum memiliki transaksi pesanan pada status ini.</p>
                <div>
                    <a href="{{ route('products.index') }}" class="btn btn-kk-primary px-4 py-2">
                        <i class="fas fa-shopping-bag me-2"></i> Belanja Sekarang
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
