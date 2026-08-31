@extends('layouts.app')

@section('title', 'Katalog Produk Sembako - KlikKartini')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h3 class="fw-extrabold text-dark mb-1">Katalog Produk Sembako</h3>
        <p class="text-muted small mb-0">Temukan bahan pokok lengkap dan berkualitas untuk kebutuhan harian Anda</p>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Sidebar Filter -->
            <div class="col-lg-3">
                <div class="card card-modern p-4 sticky-lg-top border-0 bg-white shadow-sm" style="top: 100px;">
                    <h5 class="fw-bold text-dark mb-3">Filter & Kategori</h5>
                    
                    <!-- Search Input -->
                    <form action="{{ route('products.index') }}" method="GET">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-dark">Pencarian Produk</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control form-control-sm bg-light rounded-pill-start border-end-0 ps-3 py-2" placeholder="Cari nama barang..." value="{{ request('search') }}">
                                <button class="btn btn-kk-primary btn-sm rounded-pill-end px-3" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>

                        <!-- Sort Options -->
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-dark">Urutkan Berdasarkan</label>
                            <select name="sort" class="form-select form-select-sm bg-light rounded-pill px-3 py-2 border-0" onchange="this.form.submit()">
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
                        <a href="{{ route('products.index', array_merge(request()->query(), ['category' => null])) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-0 {{ !request('category') ? 'fw-bold text-teal' : 'text-slate-600' }}">
                            Semua Kategori
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('products.index', array_merge(request()->query(), ['category' => $cat->slug])) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-0 {{ request('category') == $cat->slug ? 'fw-bold text-teal' : 'text-slate-600' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="badge bg-teal-subtle text-teal rounded-pill extra-small font-semibold">{{ $cat->products_count }}</span>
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
                            <div class="card card-modern product-card-hover h-100 p-3 position-relative d-flex flex-column border-0 bg-white shadow-sm">
                                
                                <!-- Product Image Box with Hover Action Overlay (Screenshot 147(1) Inspired) -->
                                <div class="product-img-wrapper rounded-4 mb-3 position-relative overflow-hidden bg-light" style="aspect-ratio: 1/1;">
                                    <a href="{{ route('products.show', $product->slug) }}" class="d-block w-100 h-100">
                                        <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100 product-card-img" alt="{{ $product->name }}">
                                    </a>

                                    <!-- Badges (Promo & Expired) -->
                                    <div class="position-absolute top-0 start-0 m-2 z-2 d-flex flex-column gap-1 pointer-events-none">
                                        @if($product->is_expired)
                                            <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 extra-small font-bold shadow-sm">
                                                <i class="fas fa-times-circle me-1"></i> EXPIRED
                                            </span>
                                        @elseif($product->discount_percent > 0)
                                            <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 extra-small font-bold shadow-sm">
                                                -{{ $product->discount_percent }}%
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Top Right Action Circle Group (Wishlist & Quick View) -->
                                    <div class="action-circle-group">
                                        <button type="button" class="action-circle-btn" onclick="toggleWishlistGlobal({{ $product->id }}, this)" title="{{ $isFav ? 'Hapus dari Favorit' : 'Tambahkan ke Favorit' }}">
                                            <i class="{{ $isFav ? 'fas text-danger' : 'far' }} fa-heart fs-6"></i>
                                        </button>
                                        <button type="button" class="action-circle-btn" data-bs-toggle="modal" data-bs-target="#quickViewModalCat{{ $product->id }}" title="Quick View Produk">
                                            <i class="fas fa-eye fs-6 text-teal"></i>
                                        </button>
                                    </div>

                                    <!-- Bottom Add to Cart Hover Bar (Requirement 3 & 4) -->
                                    <div class="bottom-cart-bar">
                                        @if(!$product->is_expired && $product->stock > 0)
                                            <button type="button" class="btn btn-kk-primary w-100 btn-sm rounded-pill font-bold shadow-sm py-2" onclick="addToCartGlobal({{ $product->id }}, null, 1, this)">
                                                <i class="fas fa-cart-plus me-1"></i> + Keranjang
                                            </button>
                                        @else
                                            <button class="btn btn-secondary w-100 btn-sm rounded-pill font-semibold py-2" disabled>
                                                <i class="fas fa-ban me-1"></i> {{ $product->is_expired ? 'Expired' : 'Stok Habis' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="card-body p-0 d-flex flex-column flex-grow-1">
                                    <span class="badge badge-category mb-2 align-self-start">{{ $product->category->name }}</span>
                                    <h6 class="fw-bold text-dark mb-2 text-truncate" title="{{ $product->name }}">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                                    </h6>

                                    <div class="mt-auto pt-2">
                                        <div class="d-flex align-items-baseline gap-2 mb-2">
                                            <span class="fw-extrabold fs-5 text-teal">
                                                {{ \App\Helpers\Helper::rp($product->effective_price) }}
                                            </span>
                                            @if($product->discount_percent > 0)
                                                <span class="text-muted text-decoration-line-through small">
                                                    {{ \App\Helpers\Helper::rp($product->price) }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between pt-2 border-top extra-small text-muted">
                                            <span>Stok: <strong>{{ $product->stock }} Pcs</strong></span>
                                            <span class="text-teal font-semibold"><i class="fas fa-store me-1"></i> Ambil di Toko</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- QUICK VIEW MODAL (Screenshot 157 Inspired Requirement 2) -->
                        <div class="modal fade" id="quickViewModalCat{{ $product->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 rounded-5 shadow-2xl overflow-hidden bg-white animate-scale-up">
                                    <div class="modal-header border-0 pb-0">
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4 p-md-5">
                                        <div class="row g-4 align-items-center">
                                            <!-- Left: Image Box -->
                                            <div class="col-md-5">
                                                <div class="rounded-4 overflow-hidden border bg-light shadow-sm position-relative" style="aspect-ratio: 1/1;">
                                                    <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100" alt="{{ $product->name }}">
                                                </div>
                                            </div>

                                            <!-- Right: Detailed Info (Screenshot 157 Layout) -->
                                            <div class="col-md-7">
                                                <span class="badge bg-teal-subtle text-teal border border-teal rounded-pill px-3 py-1 font-semibold mb-2 d-inline-block">
                                                    {{ $product->category->name }}
                                                </span>
                                                <h3 class="fw-extrabold text-dark mb-2">{{ $product->name }}</h3>
                                                
                                                <div class="d-flex align-items-center gap-3 text-secondary extra-small mb-3">
                                                    <span><i class="fas fa-boxes text-teal me-1"></i> Stok Tersedia: <strong>{{ $product->stock }} Pcs</strong></span>
                                                    <span>|</span>
                                                    <span class="text-teal font-semibold"><i class="fas fa-check-circle me-1"></i> Toko Kelontong Terverifikasi</span>
                                                </div>

                                                <!-- Price Display Card -->
                                                <div class="p-3 bg-light rounded-4 border mb-3">
                                                    <span class="text-muted extra-small d-block text-uppercase font-bold tracking-wider">HARGA PRODUK</span>
                                                    <h2 class="fw-extrabold text-teal mb-0" id="qvPriceDisplayCat{{ $product->id }}">
                                                        {{ \App\Helpers\Helper::rp($product->effective_price) }}
                                                    </h2>
                                                </div>

                                                <!-- Details Metadata -->
                                                <div class="row g-2 mb-3 text-muted extra-small">
                                                    <div class="col-6"><i class="fas fa-weight-hanging me-1 text-teal"></i> Berat Kemasan: <strong>{{ $product->weight ?? 250 }} gram</strong></div>
                                                    <div class="col-6"><i class="fas fa-store me-1 text-teal"></i> Metode: <strong>Ambil di Toko (Click & Collect)</strong></div>
                                                </div>

                                                @if($product->expiry_date)
                                                    <div class="mb-3 p-2.5 rounded-3 bg-light border d-flex align-items-center justify-content-between extra-small">
                                                        <span><i class="fas fa-calendar-alt text-teal me-1"></i> Tanggal Kedaluwarsa: <strong>{{ \App\Helpers\Helper::tgl_indo($product->expiry_date) }}</strong></span>
                                                        <span class="badge bg-teal text-white rounded-pill px-2.5 py-1">MASIH SEGAR</span>
                                                    </div>
                                                @endif

                                                <!-- Packaging Variant Selector Pills -->
                                                @if($product->packagings && $product->packagings->count() > 0)
                                                    <div class="mb-3 p-3 bg-light rounded-4 border">
                                                        <label class="fw-bold text-dark small d-block mb-2"><i class="fas fa-box-open text-teal me-1"></i> Pilih Opsi Kemasan Produk:</label>
                                                        <div class="packaging-options-container d-flex flex-wrap gap-2">
                                                            @foreach($product->packagings as $pkg)
                                                                <label class="btn-packaging-option {{ $pkg->is_default ? 'active' : '' }}" onclick="selectPackagingOption('qvPriceDisplayCat{{ $product->id }}', '{{ \App\Helpers\Helper::rp($pkg->price) }}', this)">
                                                                    <input type="radio" name="qv_packaging_id_cat_{{ $product->id }}" value="{{ $pkg->id }}" class="d-none" {{ $pkg->is_default ? 'checked' : '' }}>
                                                                    <span>{{ $pkg->name }} ({{ \App\Helpers\Helper::rp($pkg->price) }})</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif

                                                <!-- Quantity Selector -->
                                                <div class="d-flex align-items-center gap-3 mb-4">
                                                    <label class="fw-bold text-dark small mb-0">Jumlah Beli:</label>
                                                    <div class="input-group input-group-sm rounded-pill border overflow-hidden" style="width: 120px;">
                                                        <button type="button" class="btn btn-light border-end" onclick="let inp = document.getElementById('qvQtyCat{{ $product->id }}'); if(parseInt(inp.value)>1) inp.value = parseInt(inp.value)-1;"><i class="fas fa-minus small"></i></button>
                                                        <input type="number" id="qvQtyCat{{ $product->id }}" class="form-control form-control-sm text-center fw-bold border-0 bg-white" value="1" min="1" max="{{ $product->stock }}">
                                                        <button type="button" class="btn btn-light border-start" onclick="let inp = document.getElementById('qvQtyCat{{ $product->id }}'); if(parseInt(inp.value)<{{ $product->stock }}) inp.value = parseInt(inp.value)+1;"><i class="fas fa-plus small"></i></button>
                                                    </div>
                                                </div>

                                                <!-- Action Buttons (Add to Cart, Wishlist, Full Details) -->
                                                <div class="d-flex flex-wrap gap-2">
                                                    @if(!$product->is_expired && $product->stock > 0)
                                                        <button type="button" class="btn btn-kk-primary flex-grow-1 py-3 font-bold rounded-pill shadow-sm" onclick="let pkg = document.querySelector('input[name=\'qv_packaging_id_cat_{{ $product->id }}\']:checked'); addToCartGlobal({{ $product->id }}, pkg ? pkg.value : null, document.getElementById('qvQtyCat{{ $product->id }}').value, this)">
                                                            <i class="fas fa-cart-plus me-2"></i> Tambah Ke Keranjang
                                                        </button>
                                                    @else
                                                        <button class="btn btn-secondary flex-grow-1 py-3 font-bold rounded-pill" disabled>
                                                            <i class="fas fa-ban me-2"></i> Tidak Dapat Dibeli
                                                        </button>
                                                    @endif
                                                    
                                                    <button type="button" class="btn btn-outline-danger py-3 px-4 font-semibold rounded-pill" onclick="toggleWishlistGlobal({{ $product->id }}, this)">
                                                        <i class="{{ $isFav ? 'fas text-danger' : 'far' }} fa-heart me-1"></i> Favoritkan
                                                    </button>
                                                </div>

                                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-kk-outline w-100 py-2.5 font-semibold rounded-pill mt-2 text-center">
                                                    <i class="fas fa-external-link-alt me-2"></i> Lihat Detail Lengkap
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 py-5 text-center text-muted">
                            <i class="fas fa-search display-4 mb-3 text-slate-300"></i>
                            <p class="fw-semibold">Tidak ada produk yang sesuai dengan pencarian Anda.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination with Bootstrap 5 Layout -->
                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
