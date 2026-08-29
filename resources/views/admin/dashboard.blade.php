@extends('layouts.admin')

@section('title', 'Admin Dashboard - KlikKartini Backoffice')
@section('page_title', 'Dashboard Backoffice & Analisis Toko')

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

<!-- Expiry Monitoring Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.expiry.index', ['status' => 'expired']) }}" class="text-decoration-none">
            <div class="card card-admin p-3 border-start border-4 border-danger">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-danger extra-small text-uppercase fw-bold">Produk Expired</span>
                        <h4 class="fw-extrabold text-danger mb-0 mt-1">{{ number_format($totalExpired) }}</h4>
                    </div>
                    <div class="stat-card-icon bg-danger-subtle text-danger" style="width: 40px; height: 40px; font-size: 1.2rem;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.expiry.index', ['status' => 'segera']) }}" class="text-decoration-none">
            <div class="card card-admin p-3 border-start border-4 border-warning">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-warning-emphasis extra-small text-uppercase fw-bold">Segera Expired (≤ 7 Hari)</span>
                        <h4 class="fw-extrabold text-warning-emphasis mb-0 mt-1">{{ number_format($totalSegeraExpired) }}</h4>
                    </div>
                    <div class="stat-card-icon bg-warning-subtle text-warning" style="width: 40px; height: 40px; font-size: 1.2rem;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.expiry.index', ['status' => 'akan']) }}" class="text-decoration-none">
            <div class="card card-admin p-3 border-start border-4 border-info">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-info-emphasis extra-small text-uppercase fw-bold">Akan Expired (≤ 30 Hari)</span>
                        <h4 class="fw-extrabold text-info-emphasis mb-0 mt-1">{{ number_format($totalAkanExpired) }}</h4>
                    </div>
                    <div class="stat-card-icon bg-info-subtle text-info" style="width: 40px; height: 40px; font-size: 1.2rem;">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.expiry.index', ['status' => 'aman']) }}" class="text-decoration-none">
            <div class="card card-admin p-3 border-start border-4 border-success">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-success extra-small text-uppercase fw-bold">Produk Aman (> 30 Hari)</span>
                        <h4 class="fw-extrabold text-success mb-0 mt-1">{{ number_format($totalAmanExpired) }}</h4>
                    </div>
                    <div class="stat-card-icon bg-success-subtle text-success" style="width: 40px; height: 40px; font-size: 1.2rem;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Revenue Analytics & Charts Row -->
<div class="row g-4 mb-4">
    <!-- Chart 1: Daily Sales Trend -->
    <div class="col-lg-6">
        <div class="card card-admin p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Grafik Penjualan 7 Hari Terakhir</h6>
                    <span class="text-muted extra-small">Realtime omset transaksi e-commerce</span>
                </div>
                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">Penjualan Harian</span>
            </div>
            <div style="height: 260px;">
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Top 5 Best-Selling Products Bar Chart -->
    <div class="col-lg-6">
        <div class="card card-admin p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h6 class="fw-bold text-dark mb-1"><i class="fas fa-fire text-danger me-1"></i> Grafik Top 5 Produk Terlaris</h6>
                    <span class="text-muted extra-small">Jumlah unit terjual berdasarkan order valid</span>
                </div>
                <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill">Top Sellers</span>
            </div>
            <div style="height: 260px;">
                <canvas id="topSellingBarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Widgets Row: Expiry Alert Table & Top Selling Ranking List -->
<div class="row g-4 mb-4">
    <!-- Expiry Alert Widget Table -->
    <div class="col-lg-7">
        <div class="card card-admin p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-exclamation-circle text-danger me-2"></i> Produk yang Perlu Perhatian (Expiry Alert)</h6>
                <a href="{{ route('admin.expiry.index') }}" class="text-success extra-small fw-bold text-decoration-none">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary extra-small">
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th class="text-center">Tgl Expired</th>
                            <th class="text-center">Status Expiry</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expiryAlertProducts as $ep)
                            <tr class="{{ $ep->expiry_category === 'EXPIRED' ? 'table-danger' : ($ep->expiry_category === 'SEGERA EXPIRED' ? 'table-warning' : '') }}">
                                <td>
                                    <img src="{{ $ep->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="40" height="40" style="object-fit: cover;">
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark small d-block text-truncate" style="max-width: 170px;">{{ $ep->name }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-category extra-small">{{ $ep->category->name }}</span>
                                </td>
                                <td class="text-center extra-small fw-semibold text-dark">
                                    {{ \App\Helpers\Helper::tgl_indo($ep->expired_at) }}
                                </td>
                                <td class="text-center">
                                    {!! $ep->expiry_badge !!}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.products.edit', $ep->id) }}" class="btn btn-light btn-sm text-primary" title="Edit Product">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted small py-3">Tidak ada produk kedaluwarsa yang memerlukan perhatian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top 5 Best Selling Ranking List -->
    <div class="col-lg-5">
        <div class="card card-admin p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-trophy text-warning me-2"></i> Rangking Produk Terlaris</h6>
                <span class="badge bg-success rounded-pill">Valid Orders Only</span>
            </div>

            <div class="d-flex flex-column gap-3">
                @forelse($topProductsFormatted as $rank => $tp)
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge {{ $rank == 0 ? 'bg-warning text-dark' : ($rank == 1 ? 'bg-secondary text-white' : ($rank == 2 ? 'bg-danger text-white' : 'bg-dark text-white')) }} rounded-circle p-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-weight: 800;">
                                #{{ $rank + 1 }}
                            </span>
                            <img src="{{ $tp['image_path'] }}" class="rounded-3" width="45" height="45" style="object-fit: cover;">
                            <div>
                                <h6 class="fw-bold text-dark mb-0 small text-truncate" style="max-width: 160px;">{{ $tp['name'] }}</h6>
                                <span class="text-muted extra-small">{{ $tp['category_name'] }}</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-extrabold text-success small">{{ $tp['qty_sold'] }} Terjual</div>
                            <span class="extra-small text-muted">{{ \App\Helpers\Helper::rp($tp['total_revenue']) }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small text-center py-3 mb-0">Belum ada transaksi penjualan selesai.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Slow Selling Products & Stock Matrix Analysis -->
<div class="row g-4">
    <div class="col-12">
        <div class="card card-admin p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h6 class="fw-bold text-dark mb-1"><i class="fas fa-chart-line text-secondary me-2"></i> Analisis Produk Kurang Laku & Matriks Penjualan-Stok</h6>
                    <span class="text-muted extra-small">Membantu keputusan restok dan promo berdasarkan periode analisis</span>
                </div>

                <!-- Period Filter Form -->
                <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex gap-2">
                    <select name="period" class="form-select form-select-sm bg-light fw-semibold" onchange="this.form.submit()">
                        <option value="7_days" {{ request('period') == '7_days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                        <option value="30_days" {{ request('period') == '30_days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                        <option value="3_months" {{ request('period') == '3_months' ? 'selected' : '' }}>3 Bulan Terakhir</option>
                        <option value="6_months" {{ request('period') == '6_months' ? 'selected' : '' }}>6 Bulan Terakhir</option>
                        <option value="all_time" {{ request('period', 'all_time') == 'all_time' ? 'selected' : '' }}>Semua Waktu</option>
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary extra-small">
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th class="text-center">Sisa Stok</th>
                            <th class="text-center">Terjual (Periode Ini)</th>
                            <th class="text-end">Total Omset</th>
                            <th class="text-center">Status Penjualan</th>
                            <th class="text-center">Matriks Stok-Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($slowSellingProducts as $sp)
                            <tr>
                                <td>
                                    <img src="{{ $sp->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="45" height="45" style="object-fit: cover;">
                                </td>
                                <td>
                                    <strong class="text-dark small d-block">{{ $sp->name }}</strong>
                                    <span class="text-muted extra-small">Ditambahkan: {{ \App\Helpers\Helper::tgl_indo($sp->created_at) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-category extra-small">{{ $sp->category->name }}</span>
                                </td>
                                <td class="text-center fw-bold">
                                    {{ $sp->stock }} Pcs
                                </td>
                                <td class="text-center fw-extrabold text-dark">
                                    {{ $sp->sold_qty }} Pcs
                                </td>
                                <td class="text-end fw-semibold text-success small">
                                    {{ \App\Helpers\Helper::rp($sp->sold_revenue) }}
                                </td>
                                <td class="text-center">
                                    @if($sp->sold_qty == 0)
                                        <span class="badge bg-danger text-white px-2 py-1"><i class="fas fa-ban me-1"></i> BELUM TERJUAL</span>
                                    @else
                                        <span class="badge bg-secondary text-white px-2 py-1"><i class="fas fa-arrow-down me-1"></i> KURANG LAKU</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {!! $sp->matrix_badge !!}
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

    // Chart 2: Top 5 Best-Selling Products Bar Chart
    const ctxTopBar = document.getElementById('topSellingBarChart').getContext('2d');
    new Chart(ctxTopBar, {
        type: 'bar',
        data: {
            labels: {!! json_encode($topSellingChartNames) !!},
            datasets: [{
                label: 'Unit Terjual (Pcs)',
                data: {!! json_encode($topSellingChartQty) !!},
                backgroundColor: '#EF4444',
                borderRadius: 8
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
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>
@endsection
