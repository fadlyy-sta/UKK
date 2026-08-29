@extends('layouts.admin')

@section('title', 'Laporan Penjualan - Toko Kartini Backoffice')
@section('page_title', 'Laporan Analisis Penjualan & Produk')

@section('content')
<div class="card card-admin p-4 mb-4">
    <!-- Filter Date Form -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-file-invoice-dollar text-success me-2"></i> Filter Laporan Penjualan</h5>
            <span class="text-muted small">Periode: <strong>{{ \App\Helpers\Helper::tgl_indo($startDate) }}</strong> s/d <strong>{{ \App\Helpers\Helper::tgl_indo($endDate) }}</strong></span>
        </div>

        <form action="{{ route('admin.reports.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2" id="reportFilterForm">
            <!-- Quick Preset Filter Buttons -->
            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('admin.reports.index', ['period' => 'daily']) }}" class="btn {{ $period === 'daily' ? 'btn-success' : 'btn-outline-secondary' }}">Hari Ini</a>
                <a href="{{ route('admin.reports.index', ['period' => 'weekly']) }}" class="btn {{ $period === 'weekly' ? 'btn-success' : 'btn-outline-secondary' }}">Minggu Ini</a>
                <a href="{{ route('admin.reports.index', ['period' => 'monthly']) }}" class="btn {{ $period === 'monthly' ? 'btn-success' : 'btn-outline-secondary' }}">Bulan Ini</a>
                <a href="{{ route('admin.reports.index', ['period' => 'yearly']) }}" class="btn {{ $period === 'yearly' ? 'btn-success' : 'btn-outline-secondary' }}">Tahun Ini</a>
            </div>

            <!-- Custom Date Toggle Select -->
            <select name="period" class="form-select form-select-sm bg-light ms-md-2" style="width: auto;" onchange="handlePeriodChange(this.value)">
                <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Hari Ini</option>
                <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="yearly" {{ $period === 'yearly' ? 'selected' : '' }}>Tahun Ini</option>
                <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Custom Tanggal</option>
            </select>

            <div id="customDateInputs" class="{{ $period === 'custom' ? 'd-flex' : 'd-none' }} align-items-center gap-2">
                <input type="date" name="start_date" class="form-control form-control-sm bg-light" value="{{ request('start_date', $startDate->format('Y-m-d')) }}">
                <span class="small text-muted">s/d</span>
                <input type="date" name="end_date" class="form-control form-control-sm bg-light" value="{{ request('end_date', $endDate->format('Y-m-d')) }}">
                <button type="submit" class="btn btn-primary btn-sm px-3 font-semibold">Terapkan</button>
            </div>

            <!-- PDF Export Button -->
            <a href="{{ route('admin.reports.pdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm fw-bold px-3 ms-md-auto">
                <i class="fas fa-file-pdf me-1"></i> Export PDF Laporan
            </a>
        </form>
    </div>

    <!-- Summary Metrics -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card p-3 bg-success-subtle border-0 rounded-4 shadow-sm">
                <span class="text-success extra-small fw-bold text-uppercase">Total Pendapatan Omset</span>
                <h3 class="fw-extrabold text-success mb-0 mt-1">{{ \App\Helpers\Helper::rp($totalRevenue) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 bg-primary-subtle border-0 rounded-4 shadow-sm">
                <span class="text-primary extra-small fw-bold text-uppercase">Jumlah Transaksi Sukses</span>
                <h3 class="fw-extrabold text-primary mb-0 mt-1">{{ number_format($totalTransactions) }} Transaksi</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 bg-warning-subtle border-0 rounded-4 shadow-sm">
                <span class="text-warning-emphasis extra-small fw-bold text-uppercase">Total Barang Terjual</span>
                <h3 class="fw-extrabold text-warning-emphasis mb-0 mt-1">{{ number_format($totalItemsSold) }} Pcs</h3>
            </div>
        </div>
    </div>

    <!-- Sales Trend Chart Section -->
    <div class="card p-4 border rounded-4 bg-white mb-4 shadow-sm">
        <h6 class="fw-bold text-dark mb-3"><i class="fas fa-chart-line text-success me-2"></i> Grafik Tren Omset Penjualan Periode Ini</h6>
        <div style="height: 300px; width: 100%;">
            <canvas id="periodSalesChart"></canvas>
        </div>
    </div>

    <!-- Analisis Produk Terlaris & Kurang Laku Grid -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card p-3 border rounded-3 bg-light h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-trophy text-warning me-1"></i> Top 5 Produk Terlaris Periode Ini</h6>
                <ul class="list-group list-group-flush rounded-3">
                    @forelse($topSellingProducts as $index => $tp)
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-white py-2">
                            <div>
                                <span class="fw-bold text-dark small">{{ $index + 1 }}. {{ $tp->product_name }}</span>
                            </div>
                            <span class="badge bg-success rounded-pill fw-bold">{{ $tp->total_qty }} Terjual</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small">Belum ada transaksi pada periode ini.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3 border rounded-3 bg-light h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-arrow-down text-danger me-1"></i> 5 Produk Kurang Laku Periode Ini</h6>
                <ul class="list-group list-group-flush rounded-3">
                    @foreach($slowSellingProducts as $sp)
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-white py-2">
                            <div>
                                <span class="fw-bold text-dark small">{{ $sp->name }}</span>
                                <span class="text-muted extra-small d-block">Stok: {{ $sp->stock }} Pcs</span>
                            </div>
                            <span class="badge bg-secondary rounded-pill fw-bold">{{ $sp->sold_qty }} Terjual</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Report Transactions Table -->
    <h6 class="fw-bold text-dark mb-3">Rincian Transaksi Pesanan Periode Ini</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-secondary small">
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Subtotal</th>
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
                        <td class="text-end fw-bold text-success small">{{ \App\Helpers\Helper::rp($order->grand_total) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function handlePeriodChange(value) {
        if (value === 'custom') {
            document.getElementById('customDateInputs').classList.remove('d-none');
            document.getElementById('customDateInputs').classList.add('d-flex');
        } else {
            document.getElementById('customDateInputs').classList.remove('d-flex');
            document.getElementById('customDateInputs').classList.add('d-none');
            document.getElementById('reportFilterForm').submit();
        }
    }

    // Chart.js Sales Trend Line Chart initialization
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('periodSalesChart').getContext('2d');
        const labels = @json($chartLabels);
        const values = @json($chartValues);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Omset Penjualan (Rp)',
                    data: values,
                    borderColor: '#16A34A',
                    backgroundColor: 'rgba(22, 163, 74, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#16A34A',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let val = context.raw || 0;
                                return 'Omset: Rp ' + val.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000).toLocaleString('id-ID') + 'k';
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
