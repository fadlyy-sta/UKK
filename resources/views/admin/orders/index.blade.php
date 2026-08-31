@extends('layouts.admin')

@section('title', 'Kelola Pesanan - KlikKartini Backoffice')
@section('page_title', 'Daftar Pesanan Pelanggan')

@section('content')
<div class="card card-admin p-4">
    <!-- Search & Filter Form -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-shopping-cart text-success me-2"></i> Transaksi Pesanan (Pickup Store)</h5>
            <span class="text-muted small">Kelola dan siapkan pesanan untuk pengambilan langsung pelanggan di toko</span>
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Cari invoice/penerima..." value="{{ request('search') }}">
            
            <select name="status" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu Pembayaran" {{ request('status') == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Siap Diambil" {{ request('status') == 'Siap Diambil' ? 'selected' : '' }}>Siap Diambil</option>
                <option value="Sudah Diambil" {{ request('status') == 'Sudah Diambil' ? 'selected' : '' }}>Sudah Diambil</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm px-3"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>No. Invoice</th>
                    <th>Tanggal Pesanan</th>
                    <th>Nama Pengambil</th>
                    <th class="text-end">Total Bayar</th>
                    <th class="text-center">Status Pesanan</th>
                    <th class="text-center">Metode</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong class="text-success d-block">{{ $order->invoice_number }}</strong>
                            <span class="text-muted extra-small">Metode: {{ strtoupper($order->payment_method) }}</span>
                        </td>
                        <td class="small text-muted">
                            {{ \App\Helpers\Helper::tgl_indo($order->created_at, true) }}
                        </td>
                        <td>
                            <strong class="text-dark d-block small">{{ $order->recipient_name }}</strong>
                            <span class="text-muted extra-small">{{ $order->recipient_phone }}</span>
                        </td>
                        <td class="text-end fw-bold text-success">
                            {{ \App\Helpers\Helper::rp($order->grand_total) }}
                        </td>
                        <td class="text-center">
                            {!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-success border border-success extra-small">
                                <i class="fas fa-store me-1"></i> AMBIL DI TOKO
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill font-semibold">
                                Detail & Process
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Belum ada transaksi pesanan yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3 d-flex justify-content-center">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
