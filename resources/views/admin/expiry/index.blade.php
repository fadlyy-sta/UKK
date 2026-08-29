@extends('layouts.admin')

@section('title', 'Monitoring Expiry Produk - KlikKartini Backoffice')
@section('page_title', 'Monitoring Tanggal Kedaluwarsa Produk')

@section('content')
<!-- Top Stat Cards for Expiry Monitoring -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.expiry.index', ['status' => 'expired']) }}" class="text-decoration-none">
            <div class="card card-admin p-4 border-start border-4 border-danger">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-danger extra-small text-uppercase fw-bold">Produk Expired</span>
                        <h3 class="fw-extrabold text-danger mb-0 mt-1">{{ number_format($totalExpired) }}</h3>
                        <span class="text-muted extra-small">Sudah Melewati Tanggal</span>
                    </div>
                    <div class="stat-card-icon bg-danger-subtle text-danger">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.expiry.index', ['status' => 'segera']) }}" class="text-decoration-none">
            <div class="card card-admin p-4 border-start border-4 border-warning">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-warning-emphasis extra-small text-uppercase fw-bold">Segera Expired (≤ 7 Hari)</span>
                        <h3 class="fw-extrabold text-warning-emphasis mb-0 mt-1">{{ number_format($totalSegera) }}</h3>
                        <span class="text-muted extra-small">Perlu Penanganan Cepat</span>
                    </div>
                    <div class="stat-card-icon bg-warning-subtle text-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.expiry.index', ['status' => 'akan']) }}" class="text-decoration-none">
            <div class="card card-admin p-4 border-start border-4 border-info">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-info-emphasis extra-small text-uppercase fw-bold">Akan Expired (≤ 30 Hari)</span>
                        <h3 class="fw-extrabold text-info-emphasis mb-0 mt-1">{{ number_format($totalAkan) }}</h3>
                        <span class="text-muted extra-small">Dalam Pantauan</span>
                    </div>
                    <div class="stat-card-icon bg-info-subtle text-info">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.expiry.index', ['status' => 'aman']) }}" class="text-decoration-none">
            <div class="card card-admin p-4 border-start border-4 border-success">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-success extra-small text-uppercase fw-bold">Produk Aman (> 30 Hari)</span>
                        <h3 class="fw-extrabold text-success mb-0 mt-1">{{ number_format($totalAman) }}</h3>
                        <span class="text-muted extra-small">Kondisi Baik</span>
                    </div>
                    <div class="stat-card-icon bg-success-subtle text-success">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="card card-admin p-4">
    <!-- Filter Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-calendar-times text-danger me-2"></i> Daftar Monitoring Kedaluwarsa</h5>
            <span class="text-muted small">Diurutkan berdasarkan tanggal kedaluwarsa paling mendesak</span>
        </div>

        <form action="{{ route('admin.expiry.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Cari produk..." value="{{ request('search') }}">
            
            <select name="status" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>EXPIRED</option>
                <option value="segera" {{ request('status') == 'segera' ? 'selected' : '' }}>≤ 7 Hari (Segera)</option>
                <option value="akan" {{ request('status') == 'akan' ? 'selected' : '' }}>≤ 30 Hari (Akan)</option>
                <option value="aman" {{ request('status') == 'aman' ? 'selected' : '' }}>Aman (> 30 Hari)</option>
            </select>

            <select name="category_id" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="sort" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="expired_asc" {{ request('sort') == 'expired_asc' ? 'selected' : '' }}>Terdekat Expired</option>
                <option value="expired_desc" {{ request('sort') == 'expired_desc' ? 'selected' : '' }}>Terjauh Expired</option>
                <option value="stock_asc" {{ request('sort') == 'stock_asc' ? 'selected' : '' }}>Stok Terendah</option>
                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm px-3"><i class="fas fa-filter me-1"></i> Filter</button>
        </form>
    </div>

    <!-- Table Expiry -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Tanggal Expired</th>
                    <th class="text-center">Sisa Hari</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="{{ $product->expiry_category === 'EXPIRED' ? 'table-danger' : ($product->expiry_category === 'SEGERA EXPIRED' ? 'table-warning' : '') }}">
                        <td>
                            <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="50" height="50" style="object-fit: cover;">
                        </td>
                        <td>
                            <strong class="text-dark d-block">{{ $product->name }}</strong>
                            <span class="text-muted extra-small">Harga: {{ \App\Helpers\Helper::rp($product->effective_price) }}</span>
                        </td>
                        <td>
                            <span class="badge badge-category">{{ $product->category->name }}</span>
                        </td>
                        <td class="text-center fw-bold">
                            {{ $product->stock }} Pcs
                        </td>
                        <td class="text-center fw-semibold text-dark">
                            {{ $product->expired_at ? \App\Helpers\Helper::tgl_indo($product->expired_at) : 'Belum diatur' }}
                        </td>
                        <td class="text-center">
                            @if($product->days_until_expired !== null)
                                @if($product->days_until_expired < 0)
                                    <span class="badge bg-danger text-white px-2 py-1">Lewat {{ abs($product->days_until_expired) }} Hari</span>
                                @elseif($product->days_until_expired == 0)
                                    <span class="badge bg-danger text-white px-2 py-1">Hari Ini!</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-dark px-2 py-1">{{ $product->days_until_expired }} Hari Lagi</span>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            {!! $product->expiry_badge !!}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-light btn-sm text-primary fw-semibold" title="Edit Expired">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada produk ditemukan sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3 d-flex justify-content-center">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
