@extends('layouts.app')

@section('title', 'Katalog Produk Sembako - KlikKartini')

@section('content')
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <h3 class="fw-extrabold text-dark mb-1">Katalog Produk Sembako</h3>
        <p class="text-secondary small mb-0">Temukan bahan pokok lengkap dan berkualitas untuk kebutuhan harian Anda</p>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Sidebar Filter -->
            <div class="col-lg-3">
                <div class="card card-modern p-4 sticky-lg-top" style="top: 90px;">
                    <h5 class="fw-bold text-dark mb-3">Filter & Kategori</h5>
                    
                    <!-- Search Input -->
                    <form action="{{ route('products.index') }}" method="GET">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-dark">Pencarian Produk</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Cari nama barang..." value="{{ request('search') }}">
                                <button class="btn btn-kk-primary btn-sm px-3" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>

                        <!-- Sort Options -->
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-dark">Urutkan Berdasarkan</label>
                            <select name="sort" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Termurah</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Termahal</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A - Z</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama: Z - A</option>
                            </select>
                        </div>
                    </form>

                    <!-- Categories List Filter -->
                    <h6 class="fw-bold text-dark mb-2">Kategori Sembako</h6>
                    <div class="list-group list-group-flush small">
                        <a href="{{ route('products.index', array_merge(request()->query(), ['category' => null])) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-0 {{ !request('category') ? 'fw-bold text-success' : 'text-secondary' }}">
                            Semua Kategori
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('products.index', array_merge(request()->query(), ['category' => $cat->slug])) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-0 {{ request('category') == $cat->slug ? 'fw-bold text-success' : 'text-secondary' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="badge bg-light text-secondary rounded-pill extra-small">{{ $cat->products_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Product Items Grid -->
            <div class="col-lg-9">
                <div class="row g-4">
                    @forelse($products as $product)
                        @php
                            $isFav = Auth::check() && Auth::user()->hasInWishlist($product->id);
                        @endphp
                        <div class="col-md-4 col-6">
                            <div class="card card-modern h-100 p-2 position-relative d-flex flex-column">
                                <!-- Discount & Promo Badges -->
                                <div class="position-absolute top-0 start-0 m-3 z-1 d-flex flex-column gap-1">
                                    @if($product->is_expired)
                                        <span class="badge bg-danger text-white rounded-pill px-3 py-1">
                                            <i class="fas fa-times-circle me-1"></i> EXPIRED
                                        </span>
                                    @elseif($product->discount_percent > 0)
                                        <span class="badge badge-promo">Diskon {{ $product->discount_percent }}%</span>
                                    @endif
                                </div>

                                <!-- Wishlist Heart Toggle Button -->
                                <button type="button" class="btn btn-light rounded-circle shadow-sm border p-2 position-absolute top-0 end-0 m-3 z-2 btn-wishlist-toggle" onclick="toggleWishlistGlobal({{ $product->id }}, this)" title="{{ $isFav ? 'Hapus dari Favorit' : 'Tambahkan ke Favorit' }}">
                                    <i class="{{ $isFav ? 'fas text-danger' : 'far' }} fa-heart fs-6"></i>
                                </button>

                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                    <div class="ratio ratio-4x3 rounded-4 overflow-hidden mb-3 bg-light">
                                        <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100" alt="{{ $product->name }}">
                                    </div>
                                </a>

                                <div class="card-body p-2 d-flex flex-column flex-grow-1">
                                    <span class="badge badge-category mb-2 align-self-start">{{ $product->category->name }}</span>
                                    <h6 class="fw-bold text-dark mb-2 text-truncate">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                                    </h6>
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex align-items-baseline gap-2 mb-2">
                                            <span class="fw-extrabold text-success fs-5">
                                                {{ \App\Helpers\Helper::rp($product->effective_price) }}
                                            </span>
                                            @if($product->discount_percent > 0)
                                                <span class="text-muted extra-small text-decoration-line-through">
                                                    {{ \App\Helpers\Helper::rp($product->price) }}
                                                </span>
                                            @endif
                                        </div>

                                        @if($product->is_expired)
                                            <button class="btn btn-secondary w-100 btn-sm rounded-pill fw-semibold" disabled>
                                                <i class="fas fa-ban me-1"></i> Expired (Tidak Dapat Dibeli)
                                            </button>
                                        @elseif($product->stock <= 0)
                                            <button class="btn btn-secondary w-100 btn-sm rounded-pill fw-semibold" disabled>
                                                Stok Habis
                                            </button>
                                        @else
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-kk-primary w-100 btn-sm rounded-pill fw-semibold">
                                                    <i class="fas fa-cart-plus me-1"></i> + Keranjang
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 py-5 text-center text-muted">
                            <i class="fas fa-search display-4 mb-3"></i>
                            <p class="fw-semibold">Tidak ada produk yang sesuai dengan pencarian Anda.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $products->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
