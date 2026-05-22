<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - PenyediaKu')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1E293B;
            --primary-rgb: 30, 41, 59;
            --accent: #3D52F5;
            --accent-gradient: linear-gradient(135deg, #3D52F5 0%, #1E3A8A 100%);
            --accent-light: rgba(61, 82, 245, 0.06);
            --accent2: #10B981;
            --light-bg: #F4F6FB;
            --card-radius: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--light-bg); color: var(--primary); }

        .admin-topbar {
            background: rgba(244, 246, 251, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            position: fixed; top: 0; left: 0; right: 0; height: 70px; z-index: 200; display:flex; align-items:center; padding: 0 28px; border-bottom: 1px solid rgba(30, 41, 59, 0.04);
        }
        .admin-topbar .brand { font-family: 'Syne', sans-serif; color: var(--primary) !important; font-size: 1.35rem; font-weight: 800; text-decoration: none; letter-spacing: -1px; }
        .admin-topbar .brand span { color: var(--accent); }

        /* Ensure admin area stays light-themed */
        .admin-sidebar { background: #fff !important; color: var(--primary) !important; }
        .admin-sidebar a { color: #475569 !important; }
        .admin-sidebar a i { color: #64748b !important; }
        .admin-topbar .brand .badge { background: #fff; color: var(--primary); border: 1px solid rgba(30,41,59,0.06); }

        .admin-sidebar { background: #fff; width: 250px; position: fixed; top: 70px; left: 0; bottom: 0; border-right: 1px solid rgba(30,41,59,0.05); overflow-y: auto; z-index: 100; padding: 24px 16px; }
        .admin-sidebar a { color: #64748b; display:flex; align-items:center; gap:12px; padding:12px 20px; font-weight:600; text-decoration:none; font-size:.92rem; border-radius:50px; margin-bottom:4px; transition: var(--transition); }
        .admin-sidebar a:hover { background: var(--accent-light); color: var(--accent); }
        .admin-sidebar a.active { background: var(--accent-gradient); color: #fff !important; font-weight:700; box-shadow: 0 8px 18px rgba(61,82,245,0.15); }
        .admin-sidebar .nav-section { padding: 18px 20px 8px; font-size:.72rem; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:1.5px; }

        .admin-main { margin-left: 250px; padding: 100px 32px 32px; min-height:100vh; }
        .card { border: 1px solid rgba(30,41,59,0.05); border-radius: var(--card-radius); box-shadow: 0 10px 30px -10px rgba(30,41,59,0.04); background:#fff; }
        .btn-accent { background: var(--accent-gradient); color: #fff; border: none; border-radius: 50px; font-weight:700; padding:9px 24px; box-shadow: 0 4px 12px rgba(61,82,245,0.15); transition:var(--transition); }
        .btn-accent:hover { transform: translateY(-1px); box-shadow: 0 8px 16px rgba(61,82,245,0.25); }

        .status-pending { background: #FEF3C7; color: #D97706; border-radius: 50px; padding: 5px 16px; font-size: .78rem; font-weight: 700; border: 1px solid rgba(217,119,6,0.12); }
        .status-approved { background: #DBEAFE; color: #2563EB; border-radius: 50px; padding: 5px 16px; font-size: .78rem; font-weight:700; border:1px solid rgba(37,99,235,0.12); }
        .status-active { background: #D1FAE5; color: #059669; border-radius:50px; padding:5px 16px; font-size:.78rem; font-weight:700; border:1px solid rgba(5,150,105,0.12); }
        .status-returned { background:#F1F5F9; color:#475569; border-radius:50px; padding:5px 16px; font-size:.78rem; font-weight:700; border:1px solid rgba(71,85,105,0.12); }
        .status-rejected { background:#FEE2E2; color:#DC2626; border-radius:50px; padding:5px 16px; font-size:.78rem; font-weight:700; border:1px solid rgba(220,38,38,0.12); }
        .status-cancelled { background:#E2E8F0; color:#64748B; border-radius:50px; padding:5px 16px; font-size:.78rem; font-weight:700; }
        .price-badge { background: var(--accent-light); color: var(--accent); font-weight:700; border-radius:12px; padding:8px 16px; font-size:.85rem; border:1px solid rgba(61,82,245,0.1); }
    </style>
</head>
<body>

<div class="admin-topbar">
    <a href="{{ route('admin.dashboard') }}" class="brand">Penyedia<span>Ku</span> <span class="badge bg-light text-dark ms-2 fw-normal border" style="font-family:'Plus Jakarta Sans'; border-color: rgba(30,41,59,0.08) !important;">Admin</span></a>
    <div class="ms-auto d-flex align-items-center gap-3">
        <span class="text-dark small fw-semibold">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-light border" style="background:#fff; color: var(--primary) !important; border-color: rgba(30,41,59,0.12) !important;"><i class="bi bi-box-arrow-right"></i></button>
        </form>
    </div>
</div>

<div class="admin-sidebar">
    <div class="nav-section">Menu</div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <div class="nav-section">Katalog</div>
    <a href="{{ route('admin.items') }}" class="{{ request()->routeIs('admin.items*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i> Barang
    </a>
    <a href="{{ route('admin.provider-applications') }}" class="{{ request()->routeIs('admin.provider-applications*') ? 'active' : '' }}">
        <i class="bi bi-shop"></i> Pengajuan Penyedia
    </a>
    <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Kategori
    </a>
    <div class="nav-section">Transaksi</div>
    <a href="{{ route('admin.rentals') }}" class="{{ request()->routeIs('admin.rentals*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Peminjaman
    </a>
    <a href="{{ route('admin.payments') }}" class="{{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
        <i class="bi bi-credit-card"></i> Pembayaran
    </a>
    <a href="{{ route('admin.provider-payouts') }}" class="{{ request()->routeIs('admin.provider-payouts*') ? 'active' : '' }}">
        <i class="bi bi-cash-coin"></i> Pengembalian Dana
    </a>
    <a href="{{ route('admin.reviews') }}" class="{{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
        <i class="bi bi-chat-left-text"></i> Ulasan
    </a>
    <div class="nav-section">Akun</div>
    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Pengguna
    </a>
</div>

<main class="admin-main">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
