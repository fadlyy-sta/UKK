@extends('layouts.app')

@section('title', 'Produk Favorit Saya - KlikKartini')

@section('content')
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="fw-extrabold text-dark mb-1"><i class="fas fa-heart text-danger me-2"></i> Produk Favorit Saya</h3>
                <p class="text-secondary small mb-0">Simpan produk yang Anda sukai agar mudah ditemukan dan dibeli kembali kapan saja</p>
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-success rounded-pill font-semibold px-4 py-2">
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
            <div class="card card-modern text-center p-5 max-w-lg mx-auto">
                <div class="bg-danger-subtle text-danger p-4 rounded-circle mx-auto mb-3" style="width: 90px; height: 90px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-heart-broken fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Belum Ada Produk Favorit</h4>
                <p class="text-secondary small mb-4">Tambahkan produk yang Anda sukai dengan menekan tombol hati ❤️ agar mudah ditemukan kembali saat berbelanja.</p>
                <a href="{{ route('products.index') }}" class="btn btn-kk-primary btn-lg rounded-pill fs-6 px-4 mx-auto">
                    <i class="fas fa-shopping-bag me-2"></i> Mulai Belanja Sekarang
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach($wishlists as $item)
                    @php $product = $item->product; @endphp
                    @if($product)
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="card card-modern h-100 p-3 d-flex flex-column position-relative {{ $product->is_expired ? 'border-danger' : '' }}">
                                <!-- Heart Toggle Delete Button -->
                                <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" class="position-absolute top-0 end-0 m-3 z-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light rounded-circle shadow-sm border p-2 text-danger" title="Hapus dari Favorit">
                                        <i class="fas fa-heart fs-5"></i>
                                    </button>
                                </form>

                                <!-- Product Image -->
                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                    <div class="ratio ratio-4x3 rounded-4 overflow-hidden mb-3 bg-light position-relative">
                                        <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80' }}" class="object-fit-cover w-100 h-100" alt="{{ $product->name }}">
                                        
                                        @if($product->discount_percent > 0)
                                            <span class="position-absolute top-0 start-0 m-2 badge badge-promo extra-small shadow">
                                                -{{ $product->discount_percent }}%
                                            </span>
                                        @endif

                                        @if($product->is_expired)
                                            <span class="position-absolute bottom-0 start-0 end-0 bg-danger text-white text-center py-1 extra-small fw-bold">
                                                <i class="fas fa-times-circle me-1"></i> KEDALUWARSA
                                            </span>
                                        @endif
                                    </div>
                                </a>

                                <!-- Product Info -->
                                <div class="d-flex flex-column flex-grow-1">
                                    <span class="badge badge-category extra-small mb-1 align-self-start">{{ $product->category->name ?? 'Sembako' }}</span>
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $product->name }}">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                                    </h6>

                                    <div class="d-flex align-items-baseline gap-2 mb-2">
                                        <span class="fw-extrabold text-success fs-6">{{ \App\Helpers\Helper::rp($product->effective_price) }}</span>
                                        @if($product->discount_percent > 0)
                                            <span class="text-muted extra-small text-decoration-line-through">{{ \App\Helpers\Helper::rp($product->price) }}</span>
                                        @endif
                                    </div>

                                    <!-- Stock & Availability Info -->
                                    <div class="mb-3 extra-small">
                                        @if($product->is_expired)
                                            <span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Tidak Tersedia (Expired)</span>
                                        @elseif($product->stock <= 0)
                                            <span class="text-danger fw-bold"><i class="fas fa-boxes me-1"></i> Stok Habis</span>
                                        @else
                                            <span class="text-secondary"><i class="fas fa-check-circle me-1 text-success"></i> Stok: <strong>{{ $product->stock }} Pcs</strong></span>
                                        @endif
                                    </div>

                                    <!-- Actions -->
                                    <div class="mt-auto d-flex flex-column gap-2">
                                        @if(!$product->is_expired && $product->stock > 0)
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-kk-primary w-100 btn-sm fw-bold rounded-pill">
                                                    <i class="fas fa-cart-plus me-1"></i> Tambah Ke Keranjang
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-secondary w-100 btn-sm rounded-pill font-semibold" disabled>
                                                <i class="fas fa-ban me-1"></i> Tidak Dapat Dibeli
                                            </button>
                                        @endif

                                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-secondary w-100 btn-sm rounded-pill font-semibold">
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
            <div class="mt-4">
                {{ $wishlists->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
