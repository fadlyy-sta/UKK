<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KlikKartini - Toko Kelontong Modern Terpercaya')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 Free Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --primary-color: #16A34A;
            --primary-hover: #15803D;
            --primary-light: #DCFCE7;
            --accent-yellow: #FACC15;
            --accent-orange: #F97316;
            --dark-text: #0F172A;
            --muted-text: #64748B;
            --bg-light: #F8FAFC;
            --card-radius: 16px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--dark-text);
            overflow-x: hidden;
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

        .nav-link {
            font-weight: 600;
            color: #334155 !important;
            padding: 0.5rem 1rem !important;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
        }

        /* Modern Card Styling */
        .card-modern {
            border: none;
            border-radius: var(--card-radius);
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(22, 163, 74, 0.12);
        }

        /* Custom Button Modern */
        .btn-kk-primary {
            background-color: var(--primary-color);
            color: #ffffff;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.6rem 1.4rem;
            border: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.25);
        }

        .btn-kk-primary:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(22, 163, 74, 0.35);
        }

        .btn-kk-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            font-weight: 600;
            border-radius: 12px;
            padding: 0.55rem 1.3rem;
            transition: all 0.25s ease;
        }

        .btn-kk-outline:hover {
            background: var(--primary-light);
            color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        /* Badges */
        .badge-promo {
            background: linear-gradient(135deg, #EF4444, #F97316);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.4em 0.8em;
            border-radius: 30px;
        }

        .badge-category {
            background-color: var(--primary-light);
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.8rem;
            padding: 0.35em 0.75em;
            border-radius: 20px;
        }

        /* Footer */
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

        .footer-divider {
            border-top: 1px solid #1E293B;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Header Navbar -->
    <nav class="navbar navbar-expand-lg navbar-kk sticky-top">
        <div class="container py-1">
            <a class="navbar-brand navbar-brand-logo d-flex align-items-center" href="{{ route('home') }}">
                <i class="fas fa-shopping-basket me-2"></i>Klik<span>Kartini</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <!-- Search Bar -->
                <form class="d-flex mx-lg-auto my-2 my-lg-0 col-lg-5" action="{{ route('products.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control border-end-0 bg-light rounded-start-pill ps-3" placeholder="Cari beras, minyak, susu, gula..." value="{{ request('search') }}">
                        <button class="btn btn-light border border-start-0 rounded-end-pill px-3 text-muted" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>

                <!-- Navigation Links -->
                <ul class="navbar-nav me-auto me-lg-0 mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">Kategori & Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('howToShop') ? 'active' : '' }}" href="{{ route('howToShop') }}">Cara Belanja</a>
                    </li>
                </ul>

                <!-- User Cart & Auth Action -->
                <div class="d-flex align-items-center gap-3">
                    @php
                        $cartCount = 0;
                        if(Auth::check()) {
                            $userCart = \App\Models\Cart::where('user_id', Auth::id())->first();
                            $cartCount = $userCart ? $userCart->cartItems()->sum('quantity') : 0;
                        } else {
                            $sessionId = session()->getId();
                            $guestCart = \App\Models\Cart::where('session_id', $sessionId)->first();
                            $cartCount = $guestCart ? $guestCart->cartItems()->sum('quantity') : 0;
                        }
                    @endphp
                    <a href="{{ route('cart.index') }}" class="btn btn-light position-relative rounded-circle p-2 text-dark shadow-sm">
                        <i class="fas fa-shopping-cart text-success fs-5"></i>
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 rounded-pill px-3 shadow-sm" type="button" data-bs-toggle="dropdown">
                                <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=16A34A&color=fff' }}" class="rounded-circle" width="30" height="30" alt="Avatar">
                                <span class="fw-semibold small d-none d-md-inline">{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                                @if(Auth::user()->isAdmin())
                                    <li><a class="dropdown-item py-2 fw-semibold text-success" href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line me-2"></i> Dashboard Admin</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item py-2" href="{{ route('orders.index') }}"><i class="fas fa-receipt me-2"></i> Riwayat Pesanan</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('profile.index') }}"><i class="fas fa-user me-2"></i> Profil Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-kk-outline py-2 px-3 fs-6">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-kk-primary py-2 px-3 fs-6">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="pt-5 pb-4">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <a class="navbar-brand navbar-brand-logo fs-3 text-white d-inline-block mb-3" href="{{ route('home') }}">
                        <i class="fas fa-shopping-basket text-success me-2"></i>Klik<span class="text-white">Kartini</span>
                    </a>
                    <p class="small text-secondary mb-3">
                        Solusi belanja sembako dan kebutuhan harian keluarga modern. Produk dijamin 100% asli, segar, berkualitas tinggi dengan pengiriman super cepat langsung ke depan pintu Anda.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5>Navigasi</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mt-3">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}">Katalog Produk</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('howToShop') }}">Cara Belanja</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Kategori Terpopuler</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mt-3">
                        <li><a href="{{ route('products.index', ['category' => 'sembako-bahan-pokok']) }}">Sembako & Bahan Pokok</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'minyak-bumbu-dapur']) }}">Minyak & Bumbu Dapur</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'minuman-susu']) }}">Minuman & Susu Segar</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'sabun-kebersihan']) }}">Sabun & Kebersihan Rumah</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Layanan Pelanggan</h5>
                    <p class="small mb-1"><i class="fas fa-map-marker-alt text-success me-2"></i>Jl. Kartini No. 45, Coblong, Kota Bandung</p>
                    <p class="small mb-1"><i class="fas fa-phone text-success me-2"></i>(022) 7890-1234 / 0812-3456-7890</p>
                    <p class="small mb-1"><i class="fas fa-envelope text-success me-2"></i>support@klikkartini.com</p>
                    <p class="small text-muted mt-2"><i class="fas fa-clock text-success me-2"></i>Buka Setiap Hari: 07:00 - 21:00 WIB</p>
                </div>
            </div>

            <div class="footer-divider pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="small mb-0">&copy; 2026 <strong>KlikKartini</strong>. All Rights Reserved. Final Project Enterprise E-Commerce.</p>
                <div class="d-flex align-items-center gap-2 fs-4 text-secondary">
                    <i class="fab fa-cc-visa me-2"></i>
                    <i class="fab fa-cc-mastercard me-2"></i>
                    <i class="fas fa-qrcode text-success"></i>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false,
                customClass: { popup: 'rounded-4' }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                showConfirmButton: true,
                confirmButtonColor: '#16A34A',
                customClass: { popup: 'rounded-4' }
            });
        @endif
    </script>
    @yield('scripts')
</body>
</html>
