@extends('layouts.admin')

@section('title', 'Kelola Pesanan - KlikKartini Backoffice')
@section('page_title', 'Manajemen Pesanan Toko')

@section('content')
<div class="card card-admin p-4">
    <!-- Status Filter Tabs -->
    <div class="d-flex overflow-x-auto gap-2 mb-4 pb-2 border-bottom">
        @foreach($statusCounts as $tabStatus => $count)
            @php
                $isActive = (request('status', 'Semua') == $tabStatus) || ($tabStatus == 'Semua' && !request('status'));
            @endphp
            <a href="{{ route('admin.orders.index', $tabStatus != 'Semua' ? ['status' => $tabStatus] : []) }}" class="btn btn-sm rounded-pill px-3 fw-semibold text-nowrap {{ $isActive ? 'btn-success' : 'btn-light border text-dark' }}">
                {{ $tabStatus }} <span class="badge {{ $isActive ? 'bg-white text-success' : 'bg-secondary-subtle text-dark' }} rounded-pill ms-1">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    <!-- Search Form -->
    <form action="{{ route('admin.orders.index') }}" method="GET" class="mb-4">
        <div class="input-group input-group-sm" style="max-width: 350px;">
            <input type="text" name="search" class="form-control bg-light" placeholder="Cari No Invoice, nama pembeli..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
        </div>
    </form>

    <!-- Orders Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Invoice</th>
                    <th>Pembeli & Kontak</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Total Pembayaran</th>
                    <th class="text-center">Ubah Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong class="text-success small d-block">{{ $order->invoice_number }}</strong>
                            <span class="extra-small text-muted">{{ $order->payment_method }}</span>
                        </td>
                        <td>
                            <span class="fw-semibold text-dark small d-block">{{ $order->recipient_name }}</span>
                            <span class="extra-small text-muted"><i class="fas fa-phone me-1"></i> {{ $order->recipient_phone }}</span>
                        </td>
                        <td class="text-center small text-muted">
                            {{ \App\Helpers\Helper::tgl_indo($order->created_at, true) }}
                        </td>
                        <td class="text-center">
                            {!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}
                        </td>
                        <td class="text-end fw-bold text-dark small">
                            {{ \App\Helpers\Helper::rp($order->grand_total) }}
                        </td>
                        <td class="text-center" style="width: 180px;">
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                @csrf
                                <select name="status" class="form-select form-select-sm bg-light extra-small fw-semibold" onchange="this.form.submit()">
                                    <option value="Menunggu Pembayaran" {{ $order->status == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Bayar</option>
                                    <option value="Diproses" {{ $order->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="Dikemas" {{ $order->status == 'Dikemas' ? 'selected' : '' }}>Dikemas</option>
                                    <option value="Dikirim" {{ $order->status == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                    <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="Dibatalkan" {{ $order->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-light btn-sm text-primary fw-semibold" title="Detail Invoice">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada pesanan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
