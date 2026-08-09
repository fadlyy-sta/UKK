@extends('layouts.admin')

@section('title', 'Admin Dashboard - KlikKartini Backoffice')
@section('page_title', 'Dashboard Backoffice')

@section('content')
<!-- Overview Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card card-admin p-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted extra-small text-uppercase fw-bold">Total Produk</span>
                    <h3 class="fw-extrabold text-dark mb-0 mt-1">{{ number_format($totalProducts) }}</h3>
                </div>
                <div class="stat-card-icon bg-success-subtle text-success">
                    <i class="fas fa-box"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-admin p-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted extra-small text-uppercase fw-bold">Total Pelanggan</span>
                    <h3 class="fw-extrabold text-dark mb-0 mt-1">{{ number_format($totalCustomers) }}</h3>
                </div>
                <div class="stat-card-icon bg-primary-subtle text-primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-admin p-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted extra-small text-uppercase fw-bold">Pesanan Hari Ini</span>
                    <h3 class="fw-extrabold text-dark mb-0 mt-1">{{ number_format($todayOrders) }}</h3>
                </div>
                <div class="stat-card-icon bg-warning-subtle text-warning">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-admin p-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted extra-small text-uppercase fw-bold">Pendapatan Bulan Ini</span>
                    <h3 class="fw-bold text-success mb-0 mt-1 fs-5">{{ \App\Helpers\Helper::rp($monthlyRevenue) }}</h3>
                </div>
                <div class="stat-card-icon bg-danger-subtle text-danger">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Revenue Analytics & Charts Row -->
<div class="row g-4 mb-4">
    <!-- Chart 1: Daily Sales Trend -->
    <div class="col-lg-8">
        <div class="card card-admin p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Grafik Penjualan 7 Hari Terakhir</h6>
                    <span class="text-muted extra-small">Realtime data omset transaksi e-commerce</span>
                </div>
                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">Penjualan Harian</span>
            </div>
            <div style="height: 300px;">
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Category Distribution -->
    <div class="col-lg-4">
        <div class="card card-admin p-4 h-100">
            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-1">Distribusi Produk Kategori</h6>
                <span class="text-muted extra-small">Persentase jumlah produk per kategori</span>
            </div>
            <div style="height: 250px;" class="d-flex align-items-center justify-content-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Widgets Row: Low Stock Alert & Recent Orders -->
<div class="row g-4">
    <!-- Low Stock Alert Widget -->
    <div class="col-lg-5">
        <div class="card card-admin p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-exclamation-triangle text-warning me-2"></i> Produk Hampir Habis</h6>
                <span class="badge bg-danger rounded-pill">{{ $lowStockProducts->count() }} Produk</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary extra-small">
                            <th>Nama Produk</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-end">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $lp)
                            <tr>
                                <td>
                                    <span class="fw-semibold text-dark small d-block text-truncate" style="max-width: 160px;">{{ $lp->name }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-category extra-small">{{ $lp->category->name }}</span>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-danger text-white px-2 py-1 rounded-pill fw-bold">{{ $lp->stock }} Pcs</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted small py-3">Semua stok produk dalam kondisi aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="col-lg-7">
        <div class="card card-admin p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-shopping-basket text-success me-2"></i> Transaksi Pesanan Terbaru</h6>
                <a href="{{ route('admin.orders.index') }}" class="text-success extra-small fw-bold text-decoration-none">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary extra-small">
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $ro)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $ro->id) }}" class="fw-bold text-success text-decoration-none extra-small">
                                        {{ $ro->invoice_number }}
                                    </a>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark small d-block">{{ $ro->recipient_name }}</span>
                                </td>
                                <td class="text-center">
                                    {!! \App\Helpers\Helper::orderStatusBadge($ro->status) !!}
                                </td>
                                <td class="text-end fw-bold text-dark small">
                                    {{ \App\Helpers\Helper::rp($ro->grand_total) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Chart 1: Daily Sales Line Chart
    const ctxSales = document.getElementById('dailySalesChart').getContext('2d');
    new Chart(ctxSales, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartDates) !!},
            datasets: [{
                label: 'Omset Penjualan (Rp)',
                data: {!! json_encode($chartSales) !!},
                borderColor: '#16A34A',
                backgroundColor: 'rgba(22, 163, 74, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#16A34A'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000) + 'k';
                        }
                    }
                }
            }
        }
    });

    // Chart 2: Category Distribution Doughnut Chart
    const ctxCat = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCat, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($catNames) !!},
            datasets: [{
                data: {!! json_encode($catProductCounts) !!},
                backgroundColor: [
                    '#16A34A', '#2563EB', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } }
            }
        }
    });
</script>
@endsection
