@extends('layouts.admin')

@section('title', 'Kelola Produk - KlikKartini Backoffice')
@section('page_title', 'Manajemen Produk')

@section('content')
<div class="card card-admin p-4">
    <!-- Top Action Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-success fw-bold px-3 py-2 rounded-3">
                <i class="fas fa-plus me-1"></i> Tambah Produk Baru
            </a>
            <a href="{{ route('admin.expiry.index') }}" class="btn btn-outline-danger fw-semibold px-3 py-2 rounded-3">
                <i class="fas fa-calendar-times me-1"></i> Expiry Monitoring
            </a>
            <a href="{{ route('admin.products.trash') }}" class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 position-relative">
                <i class="fas fa-trash-alt me-1"></i> Sampah
                @if($trashedCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $trashedCount }}
                    </span>
                @endif
            </a>
        </div>

        <!-- Search & Filter Form -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Cari produk..." value="{{ request('search') }}">
            
            <select name="category_id" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="sort" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="expired_asc" {{ request('sort') == 'expired_asc' ? 'selected' : '' }}>Terdekat Expired</option>
                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Termurah</option>
                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Termahal</option>
                <option value="stock_low" {{ request('sort') == 'stock_low' ? 'selected' : '' }}>Stok Terendah</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm px-3"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <!-- Product Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Tgl Expired</th>
                    <th class="text-center">Status Expiry</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3" width="50" height="50" style="object-fit: cover;">
                        </td>
                        <td>
                            <strong class="text-dark d-block text-truncate" style="max-width: 220px;">{{ $product->name }}</strong>
                            <span class="text-muted extra-small">Berat: {{ $product->weight_grams }}g</span>
                        </td>
                        <td>
                            <span class="badge badge-category">{{ $product->category->name }}</span>
                        </td>
                        <td class="text-end fw-bold text-success">
                            {{ \App\Helpers\Helper::rp($product->effective_price) }}
                        </td>
                        <td class="text-center">
                            @if($product->stock <= 10)
                                <span class="badge bg-danger rounded-pill px-3 py-1">{{ $product->stock }} Pcs</span>
                            @else
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">{{ $product->stock }} Pcs</span>
                            @endif
                        </td>
                        <td class="text-center extra-small font-monospace">
                            {{ $product->expired_at ? \App\Helpers\Helper::tgl_indo($product->expired_at) : 'Belum diisi' }}
                        </td>
                        <td class="text-center">
                            {!! $product->expiry_badge !!}
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-light btn-sm text-primary" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini ke sampah (Soft Delete)?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-sm text-danger" title="Soft Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data produk.</td>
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
