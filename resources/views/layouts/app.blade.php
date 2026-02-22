<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RentalKu - Sewa Barang Mudah & Terpercaya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0A2540;
            --accent: #FF6B35;
            --accent2: #00C2A8;
            --light-bg: #F5F7FA;
            --card-radius: 16px;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--light-bg); color: var(--primary); }
        
        /* Navbar */
        .navbar { background: var(--primary) !important; padding: 14px 0; }
        .navbar-brand { font-family: 'Syne', sans-serif; font-size: 1.5rem; color: #fff !important; }
        .navbar-brand span { color: var(--accent); }
        .nav-link { color: rgba(255,255,255,0.8) !important; font-weight: 500; transition: color .2s; }
        .nav-link:hover, .nav-link.active { color: var(--accent) !important; }
        .btn-accent { background: var(--accent); color: #fff; border: none; border-radius: 8px; font-weight: 600; padding: 8px 20px; }
        .btn-accent:hover { background: #e55a28; color: #fff; }

        /* Cards */
        .card { border: none; border-radius: var(--card-radius); box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .item-card { transition: transform .2s, box-shadow .2s; }
        .item-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
        .item-card img { height: 200px; object-fit: cover; border-radius: var(--card-radius) var(--card-radius) 0 0; }
        .price-badge { background: var(--accent); color: #fff; font-weight: 700; border-radius: 8px; padding: 4px 12px; font-size: .85rem; }
        
        /* Hero */
        .hero { background: linear-gradient(135deg, var(--primary) 60%, #1a3a5c); color: #fff; padding: 80px 0 60px; }
        .hero h1 { font-family: 'Syne', sans-serif; font-size: 2.8rem; font-weight: 800; }
        .hero h1 span { color: var(--accent); }
        .search-box { background: #fff; border-radius: 12px; padding: 6px 6px 6px 20px; display: flex; align-items: center; max-width: 500px; }
        .search-box input { border: none; outline: none; flex: 1; font-size: 1rem; color: var(--primary); }

        /* Category pills */
        .category-pill { background: #fff; border: 2px solid transparent; border-radius: 50px; padding: 8px 20px; font-weight: 600; color: var(--primary); transition: all .2s; cursor: pointer; text-decoration: none; display: inline-block; }
        .category-pill:hover, .category-pill.active { border-color: var(--accent); color: var(--accent); background: #fff5f0; }

        /* Sidebar admin */
        .admin-sidebar { background: var(--primary); min-height: 100vh; width: 240px; position: fixed; top: 0; left: 0; padding-top: 70px; z-index: 100; }
        .admin-sidebar a { color: rgba(255,255,255,.7); display: flex; align-items: center; gap: 10px; padding: 12px 24px; font-weight: 500; text-decoration: none; transition: all .2s; border-left: 3px solid transparent; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(255,255,255,.1); color: #fff; border-left-color: var(--accent); }
        .admin-sidebar a i { font-size: 1.1rem; }
        .admin-content { margin-left: 240px; padding: 80px 32px 32px; }
        .stat-card { border-radius: var(--card-radius); padding: 24px; color: #fff; }

        /* Status badges */
        .status-pending { background: #fff3cd; color: #856404; border-radius: 6px; padding: 3px 10px; font-size: .8rem; font-weight: 600; }
        .status-approved { background: #cfe2ff; color: #084298; border-radius: 6px; padding: 3px 10px; font-size: .8rem; font-weight: 600; }
        .status-active { background: #d1e7dd; color: #0a3622; border-radius: 6px; padding: 3px 10px; font-size: .8rem; font-weight: 600; }
        .status-returned { background: #e2e3e5; color: #41464b; border-radius: 6px; padding: 3px 10px; font-size: .8rem; font-weight: 600; }
        .status-rejected { background: #f8d7da; color: #842029; border-radius: 6px; padding: 3px 10px; font-size: .8rem; font-weight: 600; }
        .status-cancelled { background: #343a40; color: #fff; border-radius: 6px; padding: 3px 10px; font-size: .8rem; font-weight: 600; }

        footer { background: var(--primary); color: rgba(255,255,255,.7); padding: 40px 0 20px; }
        footer a { color: rgba(255,255,255,.7); text-decoration: none; }
        footer a:hover { color: var(--accent); }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Rental<span>Ku</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('catalog') ? 'active' : '' }}" href="{{ route('catalog') }}">Katalog</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-accent"><i class="bi bi-speedometer2"></i> Admin</a>
                    @else
                        <a href="{{ route('rentals.index') }}" class="nav-link"><i class="bi bi-box-seam"></i> Peminjaman Saya</a>
                    @endif
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button></form></li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-accent btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@if(session('success'))
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

@yield('content')

<footer class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="text-white fw-bold" style="font-family:'Syne',sans-serif">RentalKu</h5>
                <p class="small">Platform peminjaman barang online terpercaya. Sewa apa yang kamu butuhkan dengan mudah dan aman.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="text-white fw-bold">Navigasi</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('catalog') }}">Katalog Barang</a></li>
                    @auth<li><a href="{{ route('rentals.index') }}">Peminjaman Saya</a></li>@endauth
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="text-white fw-bold">Kontak</h6>
                <ul class="list-unstyled small">
                    <li><i class="bi bi-envelope me-2"></i>info@rentalku.id</li>
                    <li><i class="bi bi-telephone me-2"></i>0800-1234-5678</li>
                    <li><i class="bi bi-geo-alt me-2"></i>Indonesia</li>
                </ul>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,.2)">
        <p class="text-center small mb-0">&copy; {{ date('Y') }} RentalKu. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
