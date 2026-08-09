@extends('layouts.app')

@section('title', 'Katalog Sembako & Produk - KlikKartini')

@section('content')
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    {{ $selectedCategory ? $selectedCategory->name : 'Semua Produk Sembako' }}
                </h3>
                <p class="text-muted small mb-0">Menampilkan produk berkualitas segar pilihan keluarga KlikKartini</p>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Katalog Produk</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filter -->
            <div class="col-lg-3">
                <div class="card card-modern p-4 sticky-lg-top" style="top: 90px; z-index: 10;">
                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-filter text-success me-2"></i> Filter Katalog</h5>

                    <form action="{{ route('products.index') }}" method="GET" id="filterForm">
                        <!-- Search Keyword -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Cari Produk</label>
                            <input type="text" name="search" class="form-control bg-light form-control-sm" placeholder="Ketik nama barang..." value="{{ request('search') }}">
                        </div>

                        <!-- Category Filter -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-dark">Kategori</label>
                            <div class="d-flex flex-column gap-1">
                                <a href="{{ route('products.index', array_merge(request()->except('category', 'page'))) }}" class="text-decoration-none py-1 px-2 rounded-2 small {{ !request('category') ? 'bg-success text-white fw-bold' : 'text-dark hover-bg-light' }}">
                                    Semua Kategori
                                </a>
                                @foreach($categories as $cat)
                                    <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="text-decoration-none py-1 px-2 rounded-2 small d-flex justify-content-between align-items-center {{ request('category') == $cat->slug ? 'bg-success text-white fw-bold' : 'text-dark hover-bg-light' }}">
                                        <span><i class="fas {{ $cat->icon ?? 'fa-folder' }} me-2"></i> {{ $cat->name }}</span>
                                        <span class="badge bg-secondary-subtle text-dark rounded-pill">{{ $cat->products_count }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Promo Checkbox Filter -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" name="promo" value="1" class="form-check-input" id="promoCheck" {{ request('promo') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label small fw-semibold text-danger" for="promoCheck">
                                <i class="fas fa-fire me-1"></i> Hanya Produk Promo
                            </label>
                        </div>

                        <!-- Sorting -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-dark">Urutkan Berdasarkan</label>
                            <select name="sort" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Termahal</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-kk-primary w-100 btn-sm fw-bold py-2">
                            Terapkan Filter
                        </button>
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="col-lg-9">
                @if($products->count() > 0)
                    <div class="row g-4">
                        @foreach($products as $product)
                            <div class="col-md-4 col-6">
                                <div class="card card-modern h-100 p-2 position-relative">
                                    @if($product->discount_percent > 0)
                                        <span class="position-absolute top-0 start-0 m-3 badge badge-promo z-1">
                                            -{{ $product->discount_percent }}%
                                        </span>
                                    @endif

                                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                        <div class="ratio ratio-4x3 rounded-4 overflow-hidden mb-3 bg-light">
                                            <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100" alt="{{ $product->name }}">
                                        </div>
                                    </a>

                                    <div class="card-body p-2 d-flex flex-column">
                                        <span class="badge badge-category mb-2 me-auto">{{ $product->category->name }}</span>
                                        
                                        <h6 class="fw-bold text-dark mb-2 text-truncate" title="{{ $product->name }}">
                                            <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                                        </h6>

                                        <div class="mt-auto pt-2">
                                            <div class="d-flex align-items-baseline gap-2 mb-2">
                                                <span class="fw-bold fs-6 text-success">
                                                    {{ \App\Helpers\Helper::rp($product->effective_price) }}
                                                </span>
                                                @if($product->discount_percent > 0)
                                                    <span class="text-muted text-decoration-line-through extra-small">
                                                        {{ \App\Helpers\Helper::rp($product->price) }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="d-flex align-items-center justify-content-between">
                                                <small class="text-muted extra-small">Stok: <strong>{{ $product->stock }}</strong></small>
                                                
                                                <form action="{{ route('cart.add') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-kk-primary btn-sm rounded-circle p-2" title="Tambah ke Keranjang">
                                                        <i class="fas fa-cart-plus"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="card card-modern p-5 text-center">
                        <i class="fas fa-box-open fs-1 text-muted mb-3"></i>
                        <h4 class="fw-bold text-dark mb-2">Produk Tidak Ditemukan</h4>
                        <p class="text-muted small mb-3">Maaf, barang yang Anda cari belum tersedia dalam katalog kami.</p>
                        <div>
                            <a href="{{ route('products.index') }}" class="btn btn-kk-primary btn-sm px-4">Reset Filter</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
