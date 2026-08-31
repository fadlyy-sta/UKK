<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KlikKartini - Toko Kelontong Modern Sembako Lengkap')</title>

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

    <!-- Modern Premium Design System (TechSelf & Halo Inspired) -->
    <style>
        :root {
            --kk-teal: #0D9488;
            --kk-teal-dark: #0F766E;
            --kk-teal-light: #CCFBF1;
            --kk-teal-soft: #F0FDF4;
            --kk-dark: #0F172A;
            --kk-slate: #475569;
            --kk-muted: #94A3B8;
            --kk-bg: #F8FAFC;
            --kk-border: #E2E8F0;
            --kk-radius-sm: 12px;
            --kk-radius-md: 20px;
            --kk-radius-lg: 32px;
            --kk-radius-full: 9999px;
            --kk-shadow-subtle: 0 4px 20px rgba(15, 23, 42, 0.03);
            --kk-shadow-card: 0 10px 30px rgba(15, 23, 42, 0.04);
            --kk-shadow-hover: 0 20px 40px rgba(13, 148, 136, 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--kk-bg);
            color: var(--kk-dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Glassmorphism Modern Floating Navbar Container */
        .navbar-floating-wrapper {
            position: sticky;
            top: 0;
            z-index: 1040;
            padding: 16px 0;
            background: rgba(248, 250, 252, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: all 0.3s ease;
        }

        .navbar-floating-inner {
            background: #ffffff;
            border: 1px solid var(--kk-border);
            border-radius: var(--kk-radius-full);
            padding: 8px 18px;
            box-shadow: var(--kk-shadow-subtle);
        }

        .navbar-brand-logo {
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--kk-dark) !important;
            letter-spacing: -0.02em;
            text-decoration: none;
        }

        .navbar-brand-logo span.teal {
            color: var(--kk-teal);
        }

        .logo-icon-badge {
            width: 36px;
            height: 36px;
            background-color: var(--kk-teal);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.25);
        }

        /* Navigation Links */
        .nav-link-tech {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--kk-slate);
            padding: 8px 16px !important;
            border-radius: var(--kk-radius-full);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .nav-link-tech:hover, .nav-link-tech.active {
            color: var(--kk-teal);
            background-color: var(--kk-teal-light);
        }

        /* Navbar Action Buttons & Search */
        .nav-search-input {
            background-color: #F1F5F9;
            border: 1px solid transparent;
            border-radius: var(--kk-radius-full);
            padding: 8px 16px 8px 40px;
            font-size: 0.85rem;
            width: 220px;
            transition: all 0.25s ease;
        }

        .nav-search-input:focus {
            background-color: #ffffff;
            border-color: var(--kk-teal);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
            outline: none;
            width: 260px;
        }

        .action-icon-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background-color: #F8FAFC;
            border: 1px solid var(--kk-border);
            color: var(--kk-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .action-icon-btn:hover {
            background-color: var(--kk-teal-light);
            color: var(--kk-teal);
            border-color: var(--kk-teal);
            transform: translateY(-2px);
        }

        .action-badge-count {
            position: absolute;
            top: -2px;
            right: -2px;
            background-color: #EF4444;
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 9999px;
            border: 2px solid #ffffff;
        }

        /* Modern Utility Components (TechSelf Style) */
        .card-modern {
            background: #ffffff;
            border-radius: var(--kk-radius-md);
            border: 1px solid var(--kk-border);
            box-shadow: var(--kk-shadow-card);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease;
        }

        .card-modern:hover {
            transform: translateY(-6px);
            box-shadow: var(--kk-shadow-hover);
            border-color: rgba(13, 148, 136, 0.2);
        }

        /* Product Card Hover & Action Animations (TechSelf Screenshot 147(1) Inspired) */
        .product-card-hover {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease;
        }
        .product-card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(13, 148, 136, 0.15);
            border-color: rgba(13, 148, 136, 0.25) !important;
        }
        .product-img-wrapper {
            position: relative;
            aspect-ratio: 1/1;
            overflow: hidden;
            background-color: #F8FAFC;
        }
        .product-card-img {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .product-card-hover:hover .product-card-img {
            transform: scale(1.06);
        }

        /* Top Right Action Circle Group */
        .action-circle-group {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
            display: flex;
            flex-direction: column;
            gap: 8px;
            opacity: 0;
            transform: translateX(10px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .product-card-hover:hover .action-circle-group {
            opacity: 1;
            transform: translateX(0);
        }
        .action-circle-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #ffffff;
            color: #0F172A;
            border: 1px solid rgba(15, 23, 42, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
        }
        .action-circle-btn:hover {
            background: #0D9488;
            color: #ffffff;
            border-color: #0D9488;
            transform: scale(1.1);
        }

        /* Bottom Cart Bar Overlay */
        .bottom-cart-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 10px;
            z-index: 3;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0) 0%, rgba(15, 23, 42, 0.7) 100%);
            opacity: 0;
            transform: translateY(15px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .product-card-hover:hover .bottom-cart-bar {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 767.98px) {
            .action-circle-group {
                opacity: 1;
                transform: translateX(0);
            }
            .bottom-cart-bar {
                position: relative;
                opacity: 1;
                transform: translateY(0);
                background: transparent;
                padding: 6px 0 0 0;
            }
        }

        /* Modal Entrance Animation */
        @keyframes scaleUp {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-scale-up {
            animation: scaleUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Clean Proportional Pagination Styling (Bug 1 Fix) */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 0;
            gap: 6px;
        }
        .pagination .page-item .page-link {
            border-radius: 9999px !important;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--kk-dark);
            border: 1px solid var(--kk-border);
            padding: 8px 16px;
            transition: all 0.2s ease;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--kk-teal) !important;
            border-color: var(--kk-teal) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
        }
        .pagination .page-item.disabled .page-link {
            background-color: #F1F5F9 !important;
            color: var(--kk-muted) !important;
            border-color: var(--kk-border) !important;
        }
        .pagination svg {
            width: 1rem !important;
            height: 1rem !important;
            vertical-align: middle;
        }

        /* Modern Buttons */
        .btn-kk-primary {
            background-color: var(--kk-teal);
            color: #ffffff;
            font-weight: 700;
            border-radius: var(--kk-radius-full);
            padding: 10px 24px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.3);
        }

        .btn-kk-primary:hover {
            background-color: var(--kk-teal-dark);
            color: #ffffff;
            box-shadow: 0 8px 24px rgba(13, 148, 136, 0.45);
            transform: translateY(-2px);
        }

        .btn-kk-outline {
            border: 2px solid var(--kk-teal);
            color: var(--kk-teal);
            font-weight: 700;
            border-radius: var(--kk-radius-full);
            padding: 8px 22px;
            background: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-kk-outline:hover {
            background-color: var(--kk-teal);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-kk-dark {
            background-color: var(--kk-dark);
            color: #ffffff;
            font-weight: 700;
            border-radius: var(--kk-radius-full);
            padding: 10px 24px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-kk-dark:hover {
            background-color: #1E293B;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .badge-category {
            background-color: #CCFBF1 !important;
            color: #0F766E !important;
            font-weight: 700 !important;
            border: 1px solid #99F6E4 !important;
            padding: 5px 12px;
            border-radius: var(--kk-radius-full);
            font-size: 0.75rem;
        }

        .badge-packaging {
            background-color: #CCFBF1 !important;
            color: #0F766E !important;
            font-weight: 700 !important;
            border: 1px solid #0D9488 !important;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 0.75rem;
            display: inline-block;
        }

        /* High Contrast Readability Rules (Task 1 Audit) */
        .bg-teal-subtle {
            background-color: #CCFBF1 !important;
        }
        .text-teal {
            color: #0D9488 !important;
        }
        .text-teal-dark {
            color: #0F766E !important;
        }
        .border-teal {
            border-color: #0D9488 !important;
        }
        .text-muted {
            color: #475569 !important; /* Rich slate-600 for sharp readability */
        }
        .text-secondary {
            color: #334155 !important; /* Rich slate-700 */
        }
        .form-control::placeholder, .form-select::placeholder {
            color: #64748B !important;
            opacity: 1 !important;
        }

        .badge-promo {
            background-color: #EF4444;
            color: #ffffff;
            font-weight: 800;
            padding: 6px 14px;
            border-radius: var(--kk-radius-full);
            font-size: 0.75rem;
        }

        /* Modern Footer */
        footer {
            background-color: #0B132B;
            color: #94A3B8;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        footer h5 {
            color: #ffffff;
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: -0.01em;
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

    <!-- Header Navigation (Floating Minimalist Bar TechSelf Style) -->
    <header class="navbar-floating-wrapper">
        <div class="container">
            <div class="navbar-floating-inner d-flex align-items-center justify-content-between">
                
                <!-- Left: Brand Logo -->
                <a class="navbar-brand-logo d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <div class="logo-icon-badge">
                        <i class="fas fa-shopping-basket"></i>
                    </div>
                    <span><span class="teal">Klik</span>Kartini</span>
                </a>

                <!-- Center: Navigation Links -->
                <nav class="d-none d-lg-flex align-items-center gap-1">
                    <a href="{{ route('home') }}" class="nav-link-tech {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('products.index') }}" class="nav-link-tech {{ request()->routeIs('products.*') ? 'active' : '' }}">Belanja</a>
                    <a href="{{ route('pickupInfo') }}" class="nav-link-tech {{ request()->routeIs('pickupInfo') ? 'active' : '' }}">Lokasi Toko</a>
                    <a href="{{ route('about') }}" class="nav-link-tech {{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
                    <a href="{{ route('howToShop') }}" class="nav-link-tech {{ request()->routeIs('howToShop') ? 'active' : '' }}">Cara Belanja</a>
                </nav>

                <!-- Right: Search Bar & User Actions -->
                <div class="d-flex align-items-center gap-2">
                    <!-- Integrated Compact Search Form -->
                    <form action="{{ route('products.index') }}" method="GET" class="d-none d-md-block position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted fs-6"></i>
                        <input type="text" name="search" class="nav-search-input" placeholder="Cari sembako..." value="{{ request('search') }}">
                    </form>

                    <!-- Shopping Cart Icon Counter -->
                    @php
                        $cartCount = 0;
                        if(Auth::check()){
                            $cart = \App\Models\Cart::where('user_id', Auth::id())->withCount('cartItems')->first();
                            $cartCount = $cart ? $cart->cart_items_count : 0;
                        }
                    @endphp
                    <a href="{{ route('cart.index') }}" class="action-icon-btn" title="Keranjang Belanja">
                        <i class="fas fa-shopping-bag"></i>
                        <span id="cartBadgeCounter" class="action-badge-count {{ $cartCount > 0 ? '' : 'd-none' }}">{{ $cartCount }}</span>
                    </a>

                    <!-- Wishlist Heart Icon Counter -->
                    @auth
                        @php
                            $wishlistCount = Auth::user()->wishlists()->count();
                        @endphp
                        <a href="{{ route('wishlist.index') }}" class="action-icon-btn" title="Produk Favorit">
                            <i class="fas fa-heart text-danger"></i>
                            <span id="wishlistBadgeCounter" class="action-badge-count {{ $wishlistCount > 0 ? '' : 'd-none' }}">
                                {{ $wishlistCount }}
                            </span>
                        </a>
                    @endauth

                    <!-- Notification Bell Icon Counter -->
                    @auth
                        @php
                            $unreadNotifs = Auth::user()->unreadNotifications->count();
                        @endphp
                        <a href="{{ route('notifications.index') }}" class="action-icon-btn" title="Notifikasi Website">
                            <i class="fas fa-bell text-warning"></i>
                            @if($unreadNotifs > 0)
                                <span class="action-badge-count">{{ $unreadNotifs }}</span>
                            @endif
                        </a>
                    @endauth

                    <!-- Profile Dropdown or Auth Pills -->
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-kk-outline px-3 py-1 fs-6 ms-1">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-kk-primary px-4 py-2 fs-6 d-none d-sm-inline-flex">Daftar</a>
                    @else
                        <div class="dropdown ms-1">
                            <a class="d-flex align-items-center gap-2 text-decoration-none text-dark fw-bold bg-light rounded-pill px-2 py-1 border" href="#" id="userMenuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ Auth::user()->profile_photo_url }}" class="rounded-circle border" width="32" height="32" style="object-fit: cover;">
                                <span class="d-none d-sm-inline small pe-1">{{ Str::limit(Auth::user()->name, 10) }}</span>
                                <i class="fas fa-chevron-down extra-small text-muted me-1"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2 mt-2" aria-labelledby="userMenuDropdown">
                                @if(Auth::user()->role === 'admin')
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2 fw-semibold text-teal" href="{{ route('admin.dashboard') }}">
                                            <i class="fas fa-user-shield me-2 text-teal"></i> Admin Backoffice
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
                        </div>
                    @endguest

                    <!-- Mobile Toggler Button -->
                    <button class="navbar-toggler border-0 d-lg-none ms-1 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNavCollapse">
                        <i class="fas fa-bars fs-4 text-dark"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Collapse Menu -->
            <div class="collapse d-lg-none mt-2" id="mobileNavCollapse">
                <div class="card card-body border-0 shadow-lg rounded-4 p-3 bg-white">
                    <form action="{{ route('products.index') }}" method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control rounded-pill-start bg-light ps-3" placeholder="Cari sembako..." value="{{ request('search') }}">
                            <button class="btn btn-kk-primary rounded-pill-end px-3" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>

                    <div class="d-flex flex-column gap-2 font-semibold">
                        <a href="{{ route('home') }}" class="nav-link-tech {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                        <a href="{{ route('products.index') }}" class="nav-link-tech {{ request()->routeIs('products.*') ? 'active' : '' }}">Belanja</a>
                        <a href="{{ route('pickupInfo') }}" class="nav-link-tech {{ request()->routeIs('pickupInfo') ? 'active' : '' }}">Lokasi Toko</a>
                        <a href="{{ route('about') }}" class="nav-link-tech {{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
                        <a href="{{ route('howToShop') }}" class="nav-link-tech {{ request()->routeIs('howToShop') ? 'active' : '' }}">Cara Belanja</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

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

    <!-- Footer (TechSelf Minimalist & Premium Style) -->
    <footer class="py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <a class="navbar-brand-logo d-flex align-items-center gap-2 mb-3 text-white" href="{{ route('home') }}">
                        <div class="logo-icon-badge">
                            <i class="fas fa-shopping-basket"></i>
                        </div>
                        <span class="text-white">Klik<span class="teal">Kartini</span></span>
                    </a>
                    <p class="small text-muted leading-relaxed mb-4">
                        Platform e-commerce Toko Kelontong Modern KlikKartini Genuk Semarang. Menyediakan kebutuhan sembako segar, berkualitas, dan harga terjangkau dengan sistem Click & Collect.
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-teal-subtle text-teal border border-teal rounded-pill px-3 py-2 extra-small font-semibold">
                            <i class="fas fa-store me-1"></i> PICKUP ONLY (Toko Kartini)
                        </span>
                    </div>
                </div>

                <div class="col-6 col-lg-2 ms-lg-auto">
                    <h5 class="mb-3">Menu Utama</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('products.index') }}">Katalog Produk</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('howToShop') }}">Cara Belanja</a></li>
                        <li><a href="{{ route('pickupInfo') }}">Lokasi Toko</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h5 class="mb-3">Kontak & Lokasi</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><i class="fas fa-map-marker-alt text-teal me-2"></i> {{ config('klikkartini.store.address') }}</li>
                        <li><i class="fas fa-phone text-teal me-2"></i> 0812-3456-7890</li>
                        <li><i class="fas fa-envelope text-teal me-2"></i> support@klikkartini.id</li>
                    </ul>
                </div>
            </div>

            <div class="border-top border-secondary border-opacity-25 mt-5 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center extra-small text-muted">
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
                        confirmButtonColor: '#0D9488',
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

        // Global Instant Add to Cart Function via AJAX (Bug 1 Fix)
        function addToCartGlobal(productId, packagingId = null, qty = 1, btnElement = null) {
            if (btnElement && btnElement.disabled) return;
            let origContent = '';
            if (btnElement) {
                btnElement.disabled = true;
                origContent = btnElement.innerHTML;
                btnElement.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>';
            }

            let payload = {
                product_id: productId,
                quantity: qty
            };
            if (packagingId) {
                payload.product_packaging_id = packagingId;
            }

            fetch("{{ route('cart.add') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(async response => {
                if (btnElement) {
                    btnElement.disabled = false;
                    btnElement.innerHTML = origContent;
                }
                const isJson = response.headers.get('content-type')?.includes('application/json');
                const data = isJson ? await response.json() : null;

                if (!response.ok) {
                    const errorMsg = (data && data.message) ? data.message : 'Gagal menambahkan produk ke keranjang.';
                    throw new Error(errorMsg);
                }
                return data;
            })
            .then(data => {
                if (data && data.success) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message || 'Produk berhasil ditambahkan ke keranjang!',
                        showConfirmButton: false,
                        timer: 2200,
                        timerProgressBar: true
                    });

                    let cartBadge = document.getElementById('cartBadgeCounter');
                    if (cartBadge && data.cart_count !== undefined) {
                        cartBadge.textContent = data.cart_count;
                        if (data.cart_count > 0) {
                            cartBadge.classList.remove('d-none');
                        }
                    }
                }
            })
            .catch(err => {
                if (btnElement) {
                    btnElement.disabled = false;
                    btnElement.innerHTML = origContent;
                }
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Gagal',
                    text: err.message || 'Tidak dapat menambahkan produk ke keranjang.',
                    showConfirmButton: false,
                    timer: 3000
                });
            });
        }

        // Global Packaging Option Toggle Function (Bug 2 Fix)
        function selectPackagingOption(priceDisplayId, priceFormatted, labelElement) {
            if (!labelElement) return;

            let container = labelElement.closest('.packaging-options-container') || labelElement.parentElement;
            let siblingLabels = container.querySelectorAll('.btn-packaging-option');
            siblingLabels.forEach(lbl => {
                lbl.classList.remove('active');
                lbl.style.borderColor = '#CBD5E1';
                lbl.style.backgroundColor = '#FFFFFF';
                lbl.style.color = '#334155';
                lbl.style.boxShadow = 'none';
                lbl.style.fontWeight = '600';
            });

            labelElement.classList.add('active');
            labelElement.style.borderColor = '#0D9488';
            labelElement.style.backgroundColor = '#CCFBF1';
            labelElement.style.color = '#0F766E';
            labelElement.style.fontWeight = '700';
            labelElement.style.boxShadow = '0 4px 12px rgba(13, 148, 136, 0.18)';

            let radio = labelElement.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }

            if (priceDisplayId) {
                let priceEl = document.getElementById(priceDisplayId);
                if (priceEl) priceEl.textContent = priceFormatted;
            }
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
