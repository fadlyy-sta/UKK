@extends('layouts.admin')

@section('title', 'Laporan Penjualan - KlikKartini Backoffice')
@section('page_title', 'Laporan Analisis Penjualan')

@section('content')
<div class="card card-admin p-4 mb-4">
    <!-- Filter Date Form -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-file-invoice-dollar text-success me-2"></i> Filter Laporan Penjualan</h5>
            <span class="text-muted small">Periode: {{ \App\Helpers\Helper::tgl_indo($startDate) }} s/d {{ \App\Helpers\Helper::tgl_indo($endDate) }}</span>
        </div>

        <form action="{{ route('admin.reports.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <select name="period" class="form-select form-select-sm bg-light" onchange="toggleCustomDates(this.value); this.form.submit();">
                <option value="daily" {{ request('period') == 'daily' ? 'selected' : '' }}>Harian (Hari Ini)</option>
                <option value="weekly" {{ request('period') == 'weekly' ? 'selected' : '' }}>Mingguan (Minggu Ini)</option>
                <option value="monthly" {{ request('period', 'monthly') == 'monthly' ? 'selected' : '' }}>Bulanan (Bulan Ini)</option>
                <option value="yearly" {{ request('period') == 'yearly' ? 'selected' : '' }}>Tahunan (Tahun Ini)</option>
                <option value="custom" {{ request('period') == 'custom' ? 'selected' : '' }}>Custom Tanggal</option>
            </select>

            @if(request('period') == 'custom')
                <input type="date" name="start_date" class="form-control form-control-sm bg-light" value="{{ request('start_date') }}" required>
                <input type="date" name="end_date" class="form-control form-control-sm bg-light" value="{{ request('end_date') }}" required>
                <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
            @endif

            <!-- PDF Export Button -->
            <a href="{{ route('admin.reports.pdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm fw-bold px-3">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </form>
    </div>

    <!-- Summary Metrics -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card p-3 bg-success-subtle border-0 rounded-4">
                <span class="text-success extra-small fw-bold text-uppercase">Total Pendapatan Omset</span>
                <h3 class="fw-extrabold text-success mb-0 mt-1">{{ \App\Helpers\Helper::rp($totalRevenue) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 bg-primary-subtle border-0 rounded-4">
                <span class="text-primary extra-small fw-bold text-uppercase">Jumlah Transaksi Sukses</span>
                <h3 class="fw-extrabold text-primary mb-0 mt-1">{{ number_format($totalTransactions) }} Transaksi</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 bg-warning-subtle border-0 rounded-4">
                <span class="text-warning-emphasis extra-small fw-bold text-uppercase">Total Barang Terjual</span>
                <h3 class="fw-extrabold text-warning-emphasis mb-0 mt-1">{{ number_format($totalItemsSold) }} Pcs</h3>
            </div>
        </div>
    </div>

    <!-- Report Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Ongkir</th>
                    <th class="text-end">Grand Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="fw-bold text-success text-decoration-none small">
                                {{ $order->invoice_number }}
                            </a>
                        </td>
                        <td class="small text-muted">{{ \App\Helpers\Helper::tgl_indo($order->created_at, true) }}</td>
                        <td class="small text-dark">{{ $order->recipient_name }}</td>
                        <td class="text-center">{!! \App\Helpers\Helper::orderStatusBadge($order->status) !!}</td>
                        <td class="text-end small">{{ \App\Helpers\Helper::rp($order->subtotal) }}</td>
                        <td class="text-end small">{{ \App\Helpers\Helper::rp($order->shipping_cost) }}</td>
                        <td class="text-end fw-bold text-success small">{{ \App\Helpers\Helper::rp($order->grand_total) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
