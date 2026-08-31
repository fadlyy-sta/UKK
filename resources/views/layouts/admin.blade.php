<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - KlikKartini')</title>
    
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

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #16A34A;
            --primary-hover: #15803D;
            --sidebar-bg: #0F172A;
            --bg-light: #F1F5F9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            min-height: 100vh;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            color: #94A3B8;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            font-size: 1.35rem;
            font-weight: 800;
            color: #ffffff;
            border-bottom: 1px solid #1E293B;
        }

        .sidebar-brand span {
            color: var(--primary-color);
        }

        .sidebar-menu {
            padding: 1rem 0;
            list-style: none;
            margin: 0;
        }

        .sidebar-heading {
            padding: 0.75rem 1.25rem 0.25rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.25rem;
            color: #94A3B8;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-link:hover, .sidebar-link.active {
            color: #ffffff;
            background-color: #1E293B;
            border-left-color: var(--primary-color);
        }

        .sidebar-link i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 0.75rem;
        }

        /* Main Content Workspace */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .admin-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #E2E8F0;
            padding: 0.85rem 1.75rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .card-admin {
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .stat-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Admin Pagination Styling (KlikKartini Teal Theme) */
        .pagination {
            display: flex;
            padding-left: 0;
            list-style: none;
            gap: 6px;
            align-items: center;
            justify-content: center;
            margin-bottom: 0;
            flex-wrap: wrap;
        }

        .pagination .page-item .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            min-width: 38px;
            padding: 0 14px;
            font-size: 0.875rem;
            font-weight: 600;
            color: #0F172A;
            background-color: #FFFFFF;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .pagination .page-item .page-link:hover {
            color: #0D9488;
            border-color: #0D9488;
            background-color: #CCFBF1;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.15);
        }

        .pagination .page-item.active .page-link {
            color: #FFFFFF !important;
            background-color: #0D9488 !important;
            border-color: #0D9488 !important;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3) !important;
        }

        .pagination .page-item.disabled .page-link {
            color: #94A3B8 !important;
            background-color: #F8FAFC !important;
            border-color: #E2E8F0 !important;
            cursor: not-allowed;
            opacity: 0.7;
            box-shadow: none;
        }

        /* STRICT SVG BOUNDARIES FOR PAGINATION (Prevents Huge Arrow SVGs) */
        .pagination svg,
        nav[role="navigation"] svg,
        div[role="navigation"] svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            min-width: 16px !important;
            min-height: 16px !important;
            vertical-align: middle;
            display: inline-block;
            fill: currentColor;
            flex-shrink: 0;
        }

        nav[role="navigation"] {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            width: 100%;
        }

        nav[role="navigation"] .flex {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span {
            border-radius: 8px !important;
        }

        /* Custom Modal Animation & High Z-Index Backdrop (Viewport Centered) */
        .modal {
            z-index: 1060 !important;
        }
        .modal-backdrop {
            z-index: 1055 !important;
            backdrop-filter: blur(6px) !important;
            background-color: rgba(15, 23, 42, 0.65) !important;
        }
        .modal.fade .modal-dialog {
            transform: scale(0.95) translateY(10px);
            transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.22s ease-out;
        }
        .modal.show .modal-dialog {
            transform: scale(1) translateY(0);
        }

        @media (max-width: 991.98px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar.active {
                margin-left: 0;
            }
            #main-content {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-brand d-flex align-items-center">
            <i class="fas fa-shopping-basket text-success me-2 fs-3"></i>
            Klik<span>Kartini</span> <span class="badge bg-success ms-2 fs-6">Admin</span>
        </div>

        <ul class="sidebar-menu">
            <li class="sidebar-heading">Menu Utama</li>
            <li>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
            </li>

            <li class="sidebar-heading">Katalog & Stok</li>
            <li>
                <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="fas fa-box-open"></i> Kelola Produk
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i> Kategori Produk
                </a>
            </li>
            <li>
                <a href="{{ route('admin.expiry.index') }}" class="sidebar-link {{ request()->routeIs('admin.expiry.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-times text-danger"></i> Monitoring Expiry
                    @php
                        $today = \Carbon\Carbon::today();
                        $urgentExpiryCount = \App\Models\Product::whereNotNull('expired_at')
                            ->where('expired_at', '<=', $today->copy()->addDays(7))
                            ->count();
                    @endphp
                    @if($urgentExpiryCount > 0)
                        <span class="badge bg-danger ms-auto rounded-pill">{{ $urgentExpiryCount }}</span>
                    @endif
                </a>
            </li>

            <li class="sidebar-heading">Transaksi & Pelanggan</li>
            <li>
                <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i> Pesanan
                    @php
                        $pendingOrders = \App\Models\Order::where('status', 'Menunggu Pembayaran')->count();
                    @endphp
                    @if($pendingOrders > 0)
                        <span class="badge bg-warning text-dark ms-auto rounded-pill">{{ $pendingOrders }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.customers.index') }}" class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Pelanggan
                </a>
            </li>

            <li class="sidebar-heading">Laporan & Pengaturan</li>
            <li>
                <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice-dollar"></i> Laporan Penjualan
                </a>
            </li>
            <li>
                <a href="{{ route('profile.index') }}" class="sidebar-link">
                    <i class="fas fa-user-cog"></i> Profil Admin
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
                    <i class="fas fa-external-link-alt"></i> Lihat Website
                </a>
            </li>

            <li class="mt-4 px-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3 py-2 fw-semibold">
                        <i class="fas fa-sign-out-alt me-2"></i> Keluar
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Main Content Workspace -->
    <div id="main-content">
        <!-- Topbar Header -->
        <header class="admin-topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold">@yield('page_title', 'Dashboard Backoffice')</h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.products.create') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                    <i class="fas fa-plus me-1"></i> Tambah Produk
                </a>

                <div class="dropdown">
                    <button class="btn btn-light rounded-pill border-0 px-3 py-2 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=16A34A&color=fff' }}" class="rounded-circle" width="32" height="32" alt="Admin">
                        <span class="fw-bold small">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                        <li><a class="dropdown-item py-2" href="{{ route('profile.index') }}"><i class="fas fa-user-circle me-2"></i> Profil Admin</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('home') }}" target="_blank"><i class="fas fa-globe me-2"></i> Kunjungi Toko</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2"><i class="fas fa-sign-out-alt me-2"></i> Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Body Content -->
        <div class="p-4 flex-grow-1">
            @yield('content')
        </div>

        <footer class="bg-white py-3 px-4 text-center border-top small text-muted">
            &copy; 2026 <strong>KlikKartini Backoffice</strong>. Panel Administrasi Toko Kelontong Modern.
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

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
