@extends('layouts.app')

@section('title', 'Produk Favorit Saya - KlikKartini')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="fw-extrabold text-dark mb-1"><i class="fas fa-heart text-danger me-2"></i> Produk Favorit Saya</h3>
                <p class="text-muted small mb-0">Simpan produk yang Anda sukai agar mudah ditemukan dan dibeli kembali kapan saja</p>
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-kk-outline rounded-pill font-semibold px-4 py-2">
                    <i class="fas fa-store me-1"></i> Jelajahi Katalog Produk
                </a>
            </div>
        </div>
    </div>
</div>

<div class="py-5">
    <div class="container">
        @if($wishlists->count() === 0)
            <!-- Empty Wishlist Card -->
            <div class="card card-modern text-center p-5 max-w-lg mx-auto border-0 bg-white shadow-sm">
                <div class="bg-danger-subtle text-danger p-4 rounded-circle mx-auto mb-3" style="width: 90px; height: 90px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-heart-broken fs-1"></i>
                </div>
                <h4 class="fw-extrabold text-dark mb-2">Belum Ada Produk Favorit</h4>
                <p class="text-muted small mb-4">Tambahkan produk yang Anda sukai dengan menekan tombol hati ❤️ agar mudah ditemukan kembali saat berbelanja.</p>
                <a href="{{ route('products.index') }}" class="btn btn-kk-primary btn-lg rounded-pill fs-6 px-4 mx-auto font-bold">
                    <i class="fas fa-shopping-bag me-2"></i> Mulai Belanja Sekarang
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach($wishlists as $item)
                    @php $product = $item->product; @endphp
                    @if($product)
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="card card-modern product-card-hover h-100 p-3 d-flex flex-column position-relative border-0 bg-white shadow-sm">
                                
                                <!-- Product Image Area (Fixed Ratio & Badges completely separated from .ratio) -->
                                <div class="product-img-wrapper rounded-4 mb-3 position-relative overflow-hidden bg-light" style="aspect-ratio: 1/1;">
                                    <a href="{{ route('products.show', $product->slug) }}" class="d-block w-100 h-100">
                                        <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100 product-card-img" alt="{{ $product->name }}">
                                    </a>

                                    <!-- Small Compact Promo & Expired Badges (Separated from image element) -->
                                    <div class="position-absolute top-0 start-0 m-2 z-2 d-flex flex-column gap-1 pointer-events-none">
                                        @if($product->is_expired)
                                            <span class="badge bg-danger text-white rounded-pill px-2 py-1 extra-small font-bold shadow-sm">
                                                <i class="fas fa-times-circle me-1"></i> KEDALUWARSA
                                            </span>
                                        @elseif($product->discount_percent > 0)
                                            <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 extra-small font-bold shadow-sm">
                                                -{{ $product->discount_percent }}%
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Delete from Wishlist Button -->
                                    <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" class="position-absolute top-0 end-0 m-2 z-3">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-white rounded-circle shadow-sm border p-2 text-danger action-circle-btn" title="Hapus dari Favorit" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-trash-alt fs-6"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Product Info -->
                                <div class="d-flex flex-column flex-grow-1">
                                    <span class="badge badge-category extra-small mb-1 align-self-start">{{ $product->category->name ?? 'Sembako' }}</span>
                                    <h6 class="fw-bold text-dark mb-2 text-truncate" title="{{ $product->name }}">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                                    </h6>

                                    <div class="d-flex align-items-baseline gap-2 mb-2">
                                        <span class="fw-extrabold text-teal fs-5">{{ \App\Helpers\Helper::rp($product->effective_price) }}</span>
                                        @if($product->discount_percent > 0)
                                            <span class="text-muted extra-small text-decoration-line-through">{{ \App\Helpers\Helper::rp($product->price) }}</span>
                                        @endif
                                    </div>

                                    <!-- Stock & Availability Info -->
                                    <div class="mb-3 extra-small">
                                        @if($product->is_expired)
                                            <span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Expired</span>
                                        @elseif($product->stock <= 0)
                                            <span class="text-danger fw-bold"><i class="fas fa-boxes me-1"></i> Stok Habis</span>
                                        @else
                                            <span class="text-secondary"><i class="fas fa-check-circle me-1 text-teal"></i> Stok: <strong>{{ $product->stock }} Pcs</strong></span>
                                        @endif
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="mt-auto d-flex flex-column gap-2">
                                        @if(!$product->is_expired && $product->stock > 0)
                                            <button type="button" class="btn btn-kk-primary w-100 btn-sm font-bold rounded-pill py-2" onclick="addToCartGlobal({{ $product->id }}, null, 1, this)">
                                                <i class="fas fa-cart-plus me-1"></i> + Keranjang
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-secondary w-100 btn-sm rounded-pill font-semibold py-2" disabled>
                                                <i class="fas fa-ban me-1"></i> Tidak Dapat Dibeli
                                            </button>
                                        @endif

                                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-kk-outline w-100 btn-sm rounded-pill font-semibold py-2">
                                            Detail Produk
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $wishlists->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
