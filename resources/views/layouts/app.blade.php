<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PenyediaKu - Pinjam Barang dari Penyedia Terpercaya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1E293B;
            --primary-rgb: 30, 41, 59;
            --accent: #3D52F5; /* LeBank Royal Blue */
            --accent-gradient: linear-gradient(135deg, #3D52F5 0%, #1E3A8A 100%);
            --accent-light: rgba(61, 82, 245, 0.06);
            --accent2: #10B981;
            --accent2-gradient: linear-gradient(135deg, #10B981 0%, #059669 100%);
            --accent2-light: #ECFDF5;
            --light-bg: #F4F6FB; /* LeBank Off-white/Cool grey */
            --card-radius: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        * { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        html {
            scroll-behavior: smooth;
        }
        body { 
            background: var(--light-bg); 
            color: var(--primary); 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(61, 82, 245, 0.12) 0%, transparent 70%);
            filter: blur(70px);
            top: -250px;
            left: -150px;
            z-index: -1;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.03) 0%, transparent 70%);
            filter: blur(60px);
            bottom: -100px;
            right: -100px;
            z-index: -1;
            pointer-events: none;
        }
        
        /* Navbar with LeBank styling */
        .navbar { 
            background: rgba(244, 246, 251, 0.85) !important; 
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 20px 0; 
            position: sticky;
            top: 0;
            z-index: 1030;
            border-bottom: 1px solid rgba(30, 41, 59, 0.04);
            transition: var(--transition);
        }
        .navbar-brand { 
            font-family: 'Syne', sans-serif; 
            font-size: 1.65rem; 
            font-weight: 800;
            color: var(--primary) !important; 
            letter-spacing: -1px;
        }
        .navbar-brand span { 
            color: var(--accent);
        }
        .nav-link { 
            color: rgba(30, 41, 59, 0.7) !important; 
            font-weight: 600; 
            font-size: 0.95rem;
            padding: 8px 18px !important;
            border-radius: 50px;
            transition: var(--transition); 
        }
        .nav-link:hover, .nav-link.active { 
            color: var(--accent) !important; 
            background: var(--accent-light);
        }
        .btn-accent { 
            background: var(--accent-gradient); 
            color: #fff !important; 
            border: none; 
            border-radius: 50px; /* Pill shape like LeBank */
            font-weight: 700; 
            font-size: 0.9rem;
            padding: 10px 26px; 
            box-shadow: 0 8px 20px rgba(61, 82, 245, 0.2);
            transition: var(--transition);
        }
        .btn-accent:hover { 
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(61, 82, 245, 0.3);
            filter: brightness(1.05);
        }
        .btn-accent:active {
            transform: translateY(0);
        }

        /* Outline button in navbar (Light Mode) */
        .navbar .btn-outline-light {
            border: 1px solid rgba(30, 41, 59, 0.12);
            color: var(--primary) !important;
            background: #fff;
            border-radius: 50px;
            padding: 9px 20px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
            box-shadow: 0 2px 6px rgba(30, 41, 59, 0.02);
        }
        .navbar .btn-outline-light:hover {
            background: #fff;
            border-color: var(--accent);
            color: var(--accent) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(61, 82, 245, 0.08);
        }

        /* Dropdown custom */
        .dropdown-menu {
            border: 1px solid rgba(30, 41, 59, 0.06);
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(30, 41, 59, 0.08);
            padding: 8px;
            margin-top: 10px !important;
            background: #fff;
        }
        .dropdown-item {
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--primary);
            transition: var(--transition);
        }
        .dropdown-item:hover {
            background: var(--accent-light);
            color: var(--accent);
        }

        /* Cards with micro-animations */
        .card { 
            border: 1px solid rgba(30, 41, 59, 0.05); 
            border-radius: var(--card-radius); 
            box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04); 
            background: #fff;
            transition: var(--transition);
        }
        .item-card { 
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }
        .item-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 40px -15px rgba(61, 82, 245, 0.12); 
            border-color: rgba(61, 82, 245, 0.2);
        }
        .item-card .img-wrapper {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: #f1f5f9;
        }
        .item-card img { 
            width: 100%;
            height: 100%; 
            object-fit: cover; 
            transition: var(--transition);
        }
        .item-card:hover img {
            transform: scale(1.06);
        }
        .price-badge { 
            background: var(--accent-light); 
            color: var(--accent); 
            font-weight: 800; 
            border-radius: 12px; 
            padding: 8px 16px; 
            font-size: .85rem; 
            border: 1px solid rgba(61, 82, 245, 0.1);
            display: inline-block;
        }
        
        /* Hero section with clean light gradient */
        .hero { 
            background: radial-gradient(circle at 10% 20%, rgba(61, 82, 245, 0.12) 0%, transparent 40%),
                        radial-gradient(circle at 80% 80%, rgba(236, 72, 153, 0.03) 0%, transparent 40%),
                        #F4F6FB; 
            color: var(--primary); 
            padding: 110px 0 130px; 
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(30, 41, 59, 0.04);
        }
        .hero h1 { 
            font-family: 'Syne', sans-serif; 
            font-size: 3.6rem; 
            font-weight: 800; 
            line-height: 1.2;
            letter-spacing: -1.5px;
            color: var(--primary);
        }
        .hero h1 span { 
            color: var(--accent);
        }
        .search-box { 
            background: #fff; 
            border: 1px solid rgba(30, 41, 59, 0.08);
            border-radius: 50px; 
            padding: 8px 8px 8px 26px; 
            display: flex; 
            align-items: center; 
            max-width: 600px; 
            box-shadow: 0 15px 35px -10px rgba(30, 41, 59, 0.06);
            transition: var(--transition);
        }
        .search-box:focus-within {
            border-color: rgba(61, 82, 245, 0.3);
            box-shadow: 0 15px 40px -10px rgba(61, 82, 245, 0.15), 0 0 0 4px rgba(61, 82, 245, 0.05);
        }
        .search-box input { 
            background: transparent;
            border: none; 
            outline: none; 
            flex: 1; 
            font-size: 1.05rem; 
            color: var(--primary); 
            font-weight: 500;
        }
        .search-box input::placeholder {
            color: #94A3B8;
        }

        /* Category pills with LeBank styling */
        .category-pill { 
            background: #fff; 
            border: 1px solid rgba(30, 41, 59, 0.08); 
            border-radius: 50px; 
            padding: 11px 26px; 
            font-weight: 600; 
            font-size: 0.9rem;
            color: var(--primary); 
            transition: var(--transition); 
            cursor: pointer; 
            text-decoration: none; 
            display: inline-block; 
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.01);
        }
        .category-pill:hover, .category-pill.active { 
            border-color: transparent; 
            color: #fff !important; 
            background: var(--accent-gradient); 
            box-shadow: 0 8px 20px rgba(61, 82, 245, 0.25);
            transform: translateY(-2px);
        }

        /* Custom buttons with LeBank styling */
        .btn-outline-primary {
            border-color: var(--accent);
            color: var(--accent);
            border-radius: 50px;
            font-weight: 600;
            padding: 9px 24px;
            transition: var(--transition);
        }
        .btn-outline-primary:hover {
            background: var(--accent-gradient);
            border-color: transparent;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(61, 82, 245, 0.2);
        }

        /* Sidebar admin */
        .admin-sidebar { background: var(--primary); min-height: 100vh; width: 240px; position: fixed; top: 0; left: 0; padding-top: 70px; z-index: 100; }
        .admin-sidebar a { color: rgba(255,255,255,.7); display: flex; align-items: center; gap: 10px; padding: 12px 24px; font-weight: 500; text-decoration: none; transition: all .2s; border-left: 3px solid transparent; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(255,255,255,.1); color: #fff; border-left-color: var(--accent); }
        .admin-sidebar a i { font-size: 1.1rem; }
        .admin-content { margin-left: 240px; padding: 80px 32px 32px; }
        .stat-card { border-radius: var(--card-radius); padding: 24px; color: #fff; }

        /* Status badges */
        .status-pending { background: #FEF3C7; color: #D97706; border-radius: 50px; padding: 5px 16px; font-size: .8rem; font-weight: 700; border: 1px solid rgba(217, 119, 6, 0.12); }
        .status-approved { background: #DBEAFE; color: #2563EB; border-radius: 50px; padding: 5px 16px; font-size: .8rem; font-weight: 700; border: 1px solid rgba(37, 99, 235, 0.12); }
        .status-active { background: #D1FAE5; color: #059669; border-radius: 50px; padding: 5px 16px; font-size: .8rem; font-weight: 700; border: 1px solid rgba(5, 150, 105, 0.12); }
        .status-returned { background: #F1F5F9; color: #475569; border-radius: 50px; padding: 5px 16px; font-size: .8rem; font-weight: 700; border: 1px solid rgba(71, 85, 105, 0.12); }
        .status-rejected { background: #FEE2E2; color: #DC2626; border-radius: 50px; padding: 5px 16px; font-size: .8rem; font-weight: 700; border: 1px solid rgba(220, 38, 38, 0.12); }
        .status-cancelled { background: #E2E8F0; color: #64748B; border-radius: 50px; padding: 5px 16px; font-size: .8rem; font-weight: 700; }

        /* Footer styling */
        footer { 
            background: #0B0F19; 
            color: rgba(255,255,255,.55); 
            padding: 70px 0 35px; 
            margin-top: auto; 
            border-top: 1px solid rgba(255,255,255,0.03);
        }
        footer a { color: rgba(255,255,255,.65); text-decoration: none; transition: var(--transition); }
        footer a:hover { color: #fff; padding-left: 4px; }
        footer hr { border-color: rgba(255,255,255,.05); }
    </style>
    @stack('styles')
</head>
<body>

<!-- Ambient Background Glowing Blobs -->
<div class="position-fixed" style="width: 500px; height: 500px; background: radial-gradient(circle, rgba(99, 102, 241, 0.07) 0%, transparent 70%); filter: blur(50px); top: -100px; right: -100px; z-index: -1; pointer-events: none;"></div>
<div class="position-fixed" style="width: 600px; height: 600px; background: radial-gradient(circle, rgba(16, 185, 129, 0.05) 0%, transparent 70%); filter: blur(60px); bottom: -100px; left: -100px; z-index: -1; pointer-events: none;"></div>
<div class="position-fixed" style="width: 400px; height: 400px; background: radial-gradient(circle, rgba(236, 72, 153, 0.04) 0%, transparent 70%); filter: blur(45px); top: 35%; left: 30%; z-index: -1; pointer-events: none;"></div>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Penyedia<span>Ku</span></a>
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
                    @elseif(auth()->user()->isProvider())
                        <a href="{{ route('provider.dashboard') }}" class="btn btn-sm btn-accent"><i class="bi bi-shop"></i> Dashboard Penyedia</a>
                        <a href="{{ route('rentals.index') }}" class="nav-link"><i class="bi bi-box-seam"></i> Peminjaman Saya</a>
                    @else
                        <a href="{{ route('provider.apply') }}" class="nav-link"><i class="bi bi-shop"></i> Jadi Penyedia</a>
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
                <h5 class="text-white fw-bold" style="font-family:'Syne',sans-serif">PenyediaKu</h5>
                <p class="small">Platform penyedia barang terpercaya. Pinjam barang yang kamu butuhkan dengan mudah dan aman.</p>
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
        <p class="text-center small mb-0">&copy; {{ date('Y') }} PenyediaKu. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
