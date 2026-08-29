<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KlikKartini - Toko Kelontong Modern')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Custom Modern Styling -->
    <style>
        :root {
            --primary-color: #16A34A;
            --primary-hover: #15803D;
            --secondary-color: #0284C7;
            --dark-text: #0F172A;
            --body-bg: #F8FAFC;
            --card-radius: 16px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            color: var(--dark-text);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Glassmorphism Navbar */
        .navbar-kk {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .navbar-brand-logo {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
            letter-spacing: -0.5px;
        }

        .navbar-brand-logo span {
            color: var(--dark-text);
        }

        /* Modern Card Utility */
        .card-modern {
            background: #ffffff;
            border-radius: var(--card-radius);
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card-modern:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
        }

        /* Modern Buttons */
        .btn-kk-primary {
            background-color: var(--primary-color);
            color: #ffffff;
            font-weight: 600;
            border-radius: 9999px;
            padding: 10px 24px;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-kk-primary:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.35);
        }

        .btn-kk-outline {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            font-weight: 600;
            border-radius: 9999px;
            padding: 8px 22px;
            background: transparent;
            transition: all 0.2s ease;
        }

        .btn-kk-outline:hover {
            background-color: var(--primary-color);
            color: #ffffff;
        }

        .badge-category {
            background-color: rgba(22, 163, 74, 0.1);
            color: var(--primary-color);
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 9999px;
        }

        .badge-promo {
            background-color: #EF4444;
            color: #ffffff;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 9999px;
        }

        /* Footer Modern */
        footer {
            background-color: #0F172A;
            color: #94A3B8;
            margin-top: auto;
        }

        footer h5 {
            color: #ffffff;
            font-weight: 700;
        }

        footer a {
            color: #94A3B8;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        footer a:hover {
            color: #ffffff;
        }

        .extra-small {
            font-size: 0.75rem;
        }

        .btn-wishlist-toggle {
            transition: transform 0.2s ease, color 0.2s ease;
        }
        .btn-wishlist-toggle:hover {
            transform: scale(1.15);
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-kk sticky-top py-3">
        <div class="container">
            <a class="navbar-brand navbar-brand-logo d-flex align-items-center" href="{{ route('home') }}">
                <i class="fas fa-shopping-basket me-2 fs-3 text-success"></i>
                <span>Klik</span>Kartini
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <!-- Global Product Search Bar -->
                <form action="{{ route('products.index') }}" method="GET" class="mx-auto my-2 my-lg-0 w-50 position-relative">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control rounded-pill-start border-end-0 bg-light ps-4 py-2" placeholder="Cari beras, minyak, susu, gula..." value="{{ request('search') }}">
                        <button class="btn btn-kk-primary rounded-pill-end px-4" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>

                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark px-3" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark px-3" href="{{ route('products.index') }}">Kategori & Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark px-3" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark px-3" href="{{ route('howToShop') }}">Cara Belanja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark px-3" href="{{ route('pickupInfo') }}">Lokasi Toko</a>
                    </li>

                    <!-- Shopping Cart Icon Counter -->
                    @php
                        $cartCount = 0;
                        if(Auth::check()){
                            $cart = \App\Models\Cart::where('user_id', Auth::id())->withCount('cartItems')->first();
                            $cartCount = $cart ? $cart->cart_items_count : 0;
                        }
                    @endphp
                    <li class="nav-item">
                        <a href="{{ route('cart.index') }}" class="btn btn-light position-relative rounded-circle p-2 px-3 me-2 border" title="Keranjang Belanja">
                            <i class="fas fa-shopping-cart text-success fs-5"></i>
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </li>

                    <!-- Wishlist Heart Icon Counter -->
                    @auth
                        @php
                            $wishlistCount = Auth::user()->wishlists()->count();
                        @endphp
                        <li class="nav-item">
                            <a href="{{ route('wishlist.index') }}" class="btn btn-light position-relative rounded-circle p-2 px-3 me-2 border" title="Produk Favorit">
                                <i class="fas fa-heart text-danger fs-5"></i>
                                <span id="wishlistBadgeCounter" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $wishlistCount > 0 ? '' : 'd-none' }}">
                                    {{ $wishlistCount }}
                                </span>
                            </a>
                        </li>
                    @endauth

                    <!-- Notification Bell Icon Counter -->
                    @auth
                        @php
                            $unreadNotifs = Auth::user()->unreadNotifications->count();
                        @endphp
                        <li class="nav-item">
                            <a href="{{ route('notifications.index') }}" class="btn btn-light position-relative rounded-circle p-2 px-3 me-2 border" title="Notifikasi Website">
                                <i class="fas fa-bell text-warning fs-5"></i>
                                @if($unreadNotifs > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $unreadNotifs }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endauth

                    @guest
                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('login') }}" class="btn btn-kk-outline">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-kk-primary">Daftar</a>
                        </li>
                    @else
                        <li class="nav-item dropdown ms-lg-2">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 fw-bold text-dark" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <img src="{{ Auth::user()->profile_photo_url }}" class="rounded-circle border" width="36" height="36" style="object-fit: cover;">
                                <span>{{ Str::limit(Auth::user()->name, 12) }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2" aria-labelledby="userDropdown">
                                @if(Auth::user()->role === 'admin')
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2 fw-semibold text-success" href="{{ route('admin.dashboard') }}">
                                            <i class="fas fa-user-shield me-2"></i> Admin Backoffice
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item rounded-3 py-2" href="{{ route('profile.index') }}">
                                        <i class="fas fa-user-circle me-2 text-primary"></i> Profil Saya
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-3 py-2" href="{{ route('wishlist.index') }}">
                                        <i class="fas fa-heart me-2 text-danger"></i> Produk Favorit
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-3 py-2" href="{{ route('orders.index') }}">
                                        <i class="fas fa-file-invoice me-2 text-info"></i> Riwayat Pesanan
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-3 py-2" href="{{ route('notifications.index') }}">
                                        <i class="fas fa-bell me-2 text-warning"></i> Notifikasi
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-3 py-2 text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main>
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a class="navbar-brand navbar-brand-logo d-flex align-items-center mb-3 text-white" href="{{ route('home') }}">
                        <i class="fas fa-shopping-basket me-2 text-success"></i>
                        <span class="text-white">Klik</span><span class="text-success">Kartini</span>
                    </a>
                    <p class="small text-secondary leading-relaxed">
                        Platform e-commerce Toko Kelontong Modern KlikKartini Genuk Semarang. Menyediakan kebutuhan sembako segar, berkualitas, dan harga terjangkau dengan sistem Click & Collect.
                    </p>
                </div>

                <div class="col-6 col-lg-2 ms-lg-auto">
                    <h5 class="fs-6 mb-3">Menu Utama</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('products.index') }}">Katalog Produk</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('howToShop') }}">Cara Belanja</a></li>
                        <li><a href="{{ route('pickupInfo') }}">Lokasi Toko</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h5 class="fs-6 mb-3">Kontak & Lokasi</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><i class="fas fa-map-marker-alt text-success me-2"></i> {{ config('klikkartini.store.address') }}</li>
                        <li><i class="fas fa-phone text-success me-2"></i> 0812-3456-7890</li>
                        <li><i class="fas fa-envelope text-success me-2"></i> support@klikkartini.id</li>
                    </ul>
                </div>
            </div>

            <div class="border-top border-secondary mt-4 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center extra-small">
                <span>&copy; {{ date('Y') }} KlikKartini Toko Kelontong Modern. All rights reserved.</span>
                <span>Supported by Midtrans Payment Gateway</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Global Instant Wishlist Toggle Function -->
    <script>
        function toggleWishlistGlobal(productId, btnElement) {
            if (btnElement.disabled) return;
            btnElement.disabled = true;

            fetch("{{ url('/wishlist/toggle') }}/" + productId, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                btnElement.disabled = false;
                if (response.status === 401) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Belum Login',
                        text: 'Silakan login terlebih dahulu untuk menambahkan produk ke favorit.',
                        confirmButtonColor: '#16A34A',
                        showCancelButton: true,
                        confirmButtonText: 'Login Sekarang',
                        cancelButtonText: 'Nanti'
                    }).then((res) => {
                        if (res.isConfirmed) {
                            window.location.href = "{{ route('login') }}";
                        }
                    });
                    return null;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: data.message,
                        showConfirmButton: false,
                        timer: 2000
                    });

                    // Instant UI Heart Toggle
                    let icon = btnElement.querySelector('i');
                    let span = btnElement.querySelector('span');

                    if (data.added) {
                        if(icon) { icon.className = 'fas fa-heart fs-6 text-danger'; }
                        if(span) { span.textContent = 'Disukai'; }
                        btnElement.setAttribute('title', 'Hapus dari Favorit');
                    } else {
                        if(icon) { icon.className = 'far fa-heart fs-6'; }
                        if(span) { span.textContent = 'Favoritkan'; }
                        btnElement.setAttribute('title', 'Tambahkan ke Favorit');
                    }

                    // Live Update Navbar Wishlist Badge Counter
                    let counterBadge = document.getElementById('wishlistBadgeCounter');
                    if (counterBadge) {
                        if (data.count > 0) {
                            counterBadge.textContent = data.count;
                            counterBadge.classList.remove('d-none');
                        } else {
                            counterBadge.classList.add('d-none');
                        }
                    }
                }
            })
            .catch(err => {
                btnElement.disabled = false;
                console.error(err);
            });
        }
    </script>

    <!-- Midtrans Snap.js -->
    @php
        $snapUrl = config('midtrans.is_production') 
            ? 'https://app.midtrans.com/snap/snap.js' 
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
        $clientKey = config('midtrans.client_key');
    @endphp
    @if($clientKey)
        <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    @endif

    @yield('scripts')
</body>
</html>
