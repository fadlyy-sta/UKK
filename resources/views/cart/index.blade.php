@extends('layouts.app')

@section('title', 'Keranjang Belanja - KlikKartini')

@section('content')
<div class="py-3 bg-light border-bottom">
    <div class="container">
        <h4 class="fw-bold text-dark mb-0"><i class="fas fa-shopping-cart text-success me-2"></i> Keranjang Belanja Anda</h4>
    </div>
</div>

<div class="py-5">
    <div class="container">
        @if($cart && $cart->cartItems->count() > 0)
            <div class="row g-4">
                <!-- Cart Items List -->
                <div class="col-lg-8">
                    <div class="card card-modern p-4">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-secondary small">
                                        <th style="width: 45%;">Produk</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart->cartItems as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ $item->product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=400&q=80' }}" class="rounded-3 object-fit-cover" width="60" height="60" alt="{{ $item->product->name }}">
                                                    <div>
                                                        <h6 class="fw-bold text-dark mb-1 small">{{ $item->product->name }}</h6>
                                                        <span class="badge badge-category extra-small">{{ $item->product->category->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center fw-semibold small">
                                                {{ \App\Helpers\Helper::rp($item->unit_price) }}
                                            </td>
                                            <td class="text-center" style="width: 140px;">
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center justify-content-center gap-1">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="form-control form-control-sm text-center fw-bold" onchange="this.form.submit()">
                                                </form>
                                            </td>
                                            <td class="text-end fw-bold text-success">
                                                {{ \App\Helpers\Helper::rp($item->total_price) }}
                                            </td>
                                            <td class="text-center">
                                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link text-danger p-0" title="Hapus produk">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Card -->
                <div class="col-lg-4">
                    <div class="card card-modern p-4 sticky-lg-top" style="top: 90px;">
                        <h5 class="fw-bold text-dark mb-3">Ringkasan Belanja</h5>

                        <div class="d-flex justify-content-between mb-2 small text-secondary">
                            <span>Total Barang ({{ $cart->cartItems->sum('quantity') }} Pcs)</span>
                            <span class="fw-semibold text-dark">{{ \App\Helpers\Helper::rp($cart->total_price) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 small text-secondary">
                            <span>Estimasi Ongkir</span>
                            <span class="text-success fw-semibold">Dihitung di Checkout</span>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold text-dark">Subtotal</span>
                            <span class="fw-extrabold fs-5 text-success">{{ \App\Helpers\Helper::rp($cart->total_price) }}</span>
                        </div>

                        @auth
                            <a href="{{ route('checkout.index') }}" class="btn btn-kk-primary w-100 py-3 fw-bold fs-6">
                                Lanjut ke Checkout <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-kk-primary w-100 py-3 fw-bold fs-6">
                                Login untuk Checkout <i class="fas fa-sign-in-alt ms-2"></i>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @else
            <div class="card card-modern p-5 text-center my-4">
                <i class="fas fa-shopping-cart fs-1 text-muted mb-3"></i>
                <h4 class="fw-bold text-dark mb-2">Keranjang Belanja Anda Kosong</h4>
                <p class="text-muted small mb-4">Yuk isi keranjang Anda dengan sembako dan kebutuhan harian berkualitas!</p>
                <div>
                    <a href="{{ route('products.index') }}" class="btn btn-kk-primary px-4 py-2">
                        <i class="fas fa-shopping-bag me-2"></i> Belanja Sekarang
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
