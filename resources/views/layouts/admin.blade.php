<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - RentalKu')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #0A2540; --accent: #FF6B35; --accent2: #00C2A8; }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #F5F7FA; }

        .admin-topbar { background: var(--primary); position: fixed; top: 0; left: 0; right: 0; height: 60px; z-index: 200; display: flex; align-items: center; padding: 0 24px; }
        .admin-topbar .brand { font-family: 'Syne',sans-serif; color: #fff; font-size: 1.2rem; text-decoration: none; }
        .admin-topbar .brand span { color: var(--accent); }

        .admin-sidebar { background: #fff; width: 220px; position: fixed; top: 60px; left: 0; bottom: 0; border-right: 1px solid #e2e8f0; overflow-y: auto; z-index: 100; }
        .admin-sidebar a { color: #64748b; display: flex; align-items: center; gap: 10px; padding: 11px 20px; font-weight: 500; text-decoration: none; font-size: .9rem; border-left: 3px solid transparent; transition: all .15s; }
        .admin-sidebar a:hover { background: #f8fafc; color: var(--primary); }
        .admin-sidebar a.active { background: #fff5f0; color: var(--accent); border-left-color: var(--accent); font-weight: 600; }
        .admin-sidebar .nav-section { padding: 12px 20px 4px; font-size: .75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }

        .admin-main { margin-left: 220px; padding: 80px 28px 28px; min-height: 100vh; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 8px rgba(0,0,0,.06); }
        .btn-accent { background: var(--accent); color: #fff; border: none; }
        .btn-accent:hover { background: #e55a28; color: #fff; }

        .status-pending { background: #fef9c3; color: #854d0e; border-radius: 6px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
        .status-approved { background: #dbeafe; color: #1e40af; border-radius: 6px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
        .status-active { background: #dcfce7; color: #166534; border-radius: 6px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
        .status-returned { background: #f1f5f9; color: #475569; border-radius: 6px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
        .status-rejected { background: #fee2e2; color: #991b1b; border-radius: 6px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
        .status-cancelled { background: #1e293b; color: #fff; border-radius: 6px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
        .price-badge { background: var(--accent); color: #fff; font-weight: 700; border-radius: 6px; padding: 3px 10px; font-size: .82rem; }
    </style>
</head>
<body>

<div class="admin-topbar">
    <a href="{{ route('admin.dashboard') }}" class="brand">Rental<span>Ku</span> <span class="badge bg-secondary ms-2 fw-normal" style="font-family:'Plus Jakarta Sans'">Admin</span></a>
    <div class="ms-auto d-flex align-items-center gap-3">
        <span class="text-white small">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right"></i></button>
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
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
