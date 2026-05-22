@extends('layouts.admin')

@section('title', 'Kelola Peminjaman - Admin')

@section('content')
<div class="kelola-pemesanan-container">
    <h3 class="fw-bold mb-4" style="font-family:'Syne',sans-serif; letter-spacing: -0.5px; color: var(--primary) !important;">Kelola Pemesanan</h3>

    <!-- Filter & Search Box -->
    <div class="filter-search-card mb-4">
        <form method="GET" action="{{ route('admin.rentals') }}" class="row g-3 align-items-center">
            <!-- Search bar -->
            <div class="col-md-7">
                <div class="input-group search-group">
                    <span class="input-group-text search-icon-btn"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control search-input shadow-none" placeholder="Cari pemesan, perusahaan, atau ruangan..." value="{{ request('search') }}">
                </div>
            </div>
            
            <!-- Status Dropdown -->
            <div class="col-md-5 d-flex justify-content-md-end align-items-center gap-2">
                <span class="text-slate-400 small fw-semibold" style="white-space: nowrap; color: #64748b !important;">Filter Status:</span>
                <select name="status" class="form-select status-select shadow-none" onchange="this.form.submit()">
                    <option value="" {{ request('status') === '' ? 'selected' : '' }}>Semua</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' || request('status') === 'active' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' || request('status') === 'rejected' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Booking Table Card -->
    <div class="table-card p-4">
        <div class="table-responsive">
            <table class="table align-middle custom-table">
                <thead>
                    <tr>
                        <th style="width: 8%">ID</th>
                        <th style="width: 20%">Penyewa</th>
                        <th style="width: 22%">Ruangan</th>
                        <th style="width: 18%">Tanggal</th>
                        <th style="width: 15%">Total Harga</th>
                        <th style="width: 12%">Status</th>
                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentals as $r)
                    <tr>
                        <td class="id-cell">#{{ $r->id }}</td>
                        <td>
                            <div class="fw-bold text-dark mb-0" style="color: var(--primary) !important;">{{ $r->user->name }}</div>
                            <small class="text-secondary small-note" style="color: #64748b !important;">{{ $r->user->phone }}</small>
                        </td>
                        <td class="text-dark fw-bold" style="color: var(--primary) !important;">{{ $r->item->name }}</td>
                        <td>
                            <div class="text-dark fw-bold mb-0" style="color: var(--primary) !important;">{{ $r->start_date->format('Y-m-d') }}</div>
                            <small class="text-secondary small-note" style="color: #64748b !important;">s/d {{ $r->end_date->format('Y-m-d') }}</small>
                        </td>
                        <td class="price-cell">Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $statusLabel = 'Pending';
                                $statusClass = 'badge-pending';
                                if (in_array($r->status, ['approved', 'active'])) {
                                    $statusLabel = 'Dikonfirmasi';
                                    $statusClass = 'badge-confirmed';
                                } elseif ($r->status === 'returned') {
                                    $statusLabel = 'Selesai';
                                    $statusClass = 'badge-finished';
                                } elseif (in_array($r->status, ['cancelled', 'rejected'])) {
                                    $statusLabel = 'Dibatalkan';
                                    $statusClass = 'badge-cancelled';
                                }
                            @endphp
                            <span class="status-outline {{ $statusClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.rentals.detail', $r->id) }}" class="btn btn-action-eye" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button type="button" class="btn btn-action-trash" onclick="alert('Peminjaman tidak dapat dihapus secara langsung. Silakan batalkan atau selesaikan peminjaman.')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-5" style="color: #64748b !important;">Tidak ada data pemesanan ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Custom Pagination -->
        @if($rentals->hasPages())
        <div class="d-flex justify-content-center align-items-center gap-3 mt-4">
            @if($rentals->onFirstPage())
                <span class="btn pagination-btn disabled">Sebelumnya</span>
            @else
                <a href="{{ $rentals->previousPageUrl() }}" class="btn pagination-btn active-btn"><i class="bi bi-chevron-left me-1"></i> Sebelumnya</a>
            @endif

            <span class="text-dark small fw-semibold" style="color: var(--primary) !important;">Halaman {{ $rentals->currentPage() }} dari {{ $rentals->lastPage() }}</span>

            @if($rentals->hasMorePages())
                <a href="{{ $rentals->nextPageUrl() }}" class="btn pagination-btn active-btn">Selanjutnya <i class="bi bi-chevron-right ms-1"></i></a>
            @else
                <span class="btn pagination-btn disabled">Selanjutnya</span>
            @endif
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    /* Clean Light LeBank Theme Page Overrides */
    body {
        background-color: var(--light-bg) !important;
    }
    .admin-main {
        background-color: var(--light-bg) !important;
        padding-top: 100px !important;
    }
    
    /* Keep navbar & sidebar in clean light theme */
    .admin-topbar {
        background: rgba(244, 246, 251, 0.85) !important; 
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid rgba(30, 41, 59, 0.05) !important;
    }
    .admin-topbar .brand {
        color: var(--primary) !important;
    }
    .admin-topbar span.text-dark {
        color: var(--primary) !important;
    }

    .admin-sidebar {
        background: #fff !important;
        border-right: 1px solid rgba(30, 41, 59, 0.05) !important;
    }
    .admin-sidebar a {
        color: #64748b !important;
    }
    .admin-sidebar a:hover {
        background: var(--accent-light) !important;
        color: var(--accent) !important;
    }
    .admin-sidebar a.active {
        background: var(--accent-gradient) !important;
        color: #ffffff !important;
        box-shadow: 0 8px 18px rgba(61, 82, 245, 0.15) !important;
    }

    /* Light Theme Content Container */
    .kelola-pemesanan-container {
        color: var(--primary) !important;
        min-height: 100vh;
    }

    /* Card Box */
    .filter-search-card {
        background-color: #ffffff !important;
        border: 1px solid rgba(30, 41, 59, 0.05) !important;
        box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04) !important;
        border-radius: 16px !important;
        padding: 20px 24px !important;
    }
    
    .table-card {
        background-color: #ffffff !important;
        border: 1px solid rgba(30, 41, 59, 0.05) !important;
        box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04) !important;
        border-radius: 16px !important;
    }

    /* Inputs & Select Elements */
    .search-group {
        border: 1px solid rgba(30, 41, 59, 0.08) !important;
        border-radius: 10px !important;
        overflow: hidden !important;
        background-color: #ffffff !important;
    }
    
    .search-icon-btn {
        background: transparent !important;
        border: none !important;
        color: #94a3b8 !important;
        padding-left: 16px !important;
        padding-right: 10px !important;
    }
    
    .search-input {
        background-color: transparent !important;
        border: none !important;
        color: var(--primary) !important;
        padding: 12px 14px 12px 0 !important;
        font-size: 0.95rem !important;
    }
    .search-input::placeholder {
        color: #94A3B8 !important;
    }

    .status-select {
        background-color: #ffffff !important;
        border: 1px solid rgba(30, 41, 59, 0.08) !important;
        color: var(--primary) !important;
        border-radius: 10px !important;
        padding: 10px 36px 10px 16px !important;
        font-size: 0.92rem !important;
        font-weight: 600 !important;
        max-width: 170px !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-size: 12px 12px !important;
    }

    /* Custom Table Styling */
    .custom-table {
        margin-bottom: 0 !important;
        background-color: transparent !important;
    }
    .custom-table th {
        background-color: transparent !important;
        color: #64748b !important;
        font-weight: 700 !important;
        font-size: 0.85rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 18px 16px !important;
        border-bottom: 1px solid rgba(30, 41, 59, 0.08) !important;
    }
    .custom-table td {
        background-color: transparent !important;
        color: var(--primary) !important;
        padding: 20px 16px !important;
        border-bottom: 1px solid rgba(30, 41, 59, 0.05) !important;
        font-size: 0.95rem !important;
    }
    .custom-table tbody tr:hover td {
        background-color: rgba(61, 82, 245, 0.015) !important;
    }

    .id-cell {
        color: #94a3b8 !important;
        font-weight: 700 !important;
    }
    
    .price-cell {
        color: var(--accent) !important;
        font-weight: 700 !important;
        font-size: 1.05rem !important;
    }

    .small-note {
        font-size: 0.8rem !important;
        margin-top: 2px !important;
    }

    /* Outlined Status Badges */
    .status-outline {
        display: inline-block !important;
        font-size: 0.82rem !important;
        font-weight: 700 !important;
        padding: 6px 16px !important;
        border-radius: 50px !important;
        text-align: center !important;
        width: 100% !important;
        max-width: 130px !important;
    }
    
    .badge-pending {
        border: 1px solid rgba(245, 158, 11, 0.4) !important;
        color: #f59e0b !important;
        background-color: rgba(245, 158, 11, 0.08) !important;
    }
    
    .badge-confirmed {
        border: 1px solid rgba(16, 185, 129, 0.4) !important;
        color: #10b981 !important;
        background-color: rgba(16, 185, 129, 0.08) !important;
    }
    
    .badge-finished {
        border: 1px solid rgba(148, 163, 184, 0.4) !important;
        color: #64748b !important;
        background-color: rgba(148, 163, 184, 0.08) !important;
    }
    
    .badge-cancelled {
        border: 1px solid rgba(239, 68, 68, 0.4) !important;
        color: #ef4444 !important;
        background-color: rgba(239, 68, 68, 0.08) !important;
    }

    /* Action buttons styling */
    .btn-action-eye {
        border: 1px solid rgba(61, 82, 245, 0.3) !important;
        color: var(--accent) !important;
        background: transparent !important;
        width: 38px !important;
        height: 38px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: var(--transition) !important;
    }
    .btn-action-eye:hover {
        background-color: var(--accent) !important;
        color: #ffffff !important;
    }
    
    .btn-action-trash {
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
        color: #ef4444 !important;
        background: transparent !important;
        width: 38px !important;
        height: 38px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: var(--transition) !important;
    }
    .btn-action-trash:hover {
        background-color: #ef4444 !important;
        color: #ffffff !important;
    }

    /* Custom Pagination Button Styles */
    .pagination-btn {
        border: 1px solid rgba(30, 41, 59, 0.08) !important;
        border-radius: 8px !important;
        padding: 8px 18px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        color: #64748b !important;
        background: #ffffff !important;
        transition: var(--transition) !important;
    }
    .pagination-btn.disabled {
        opacity: 0.4 !important;
        cursor: not-allowed !important;
        background: rgba(30, 41, 59, 0.02) !important;
    }
    .pagination-btn.active-btn {
        color: var(--accent) !important;
        border-color: rgba(61, 82, 245, 0.2) !important;
    }
    .pagination-btn.active-btn:hover {
        background-color: var(--accent-light) !important;
        border-color: var(--accent) !important;
    }
</style>
@endpush
@endsection