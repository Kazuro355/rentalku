@extends('layouts.app')

@section('title', 'Katalog Barang - PenyediaKu')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <!-- Filter Sidebar -->
        <div class="col-lg-3">
            <div class="card p-4 sticky-top border-light shadow-sm" style="top:100px; z-index: 10;">
                <h6 class="fw-bold text-dark mb-4 d-flex align-items-center" style="font-family:'Syne',sans-serif; letter-spacing: -0.5px;">
                    <i class="bi bi-funnel-fill text-indigo me-2" style="color: var(--accent);"></i>Filter Kategori
                </h6>
                <form id="filterForm" action="{{ route('catalog') }}" method="GET">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <div class="d-flex flex-column gap-3">
                        <div class="form-check custom-radio-wrapper p-0 m-0">
                            <input type="radio" name="category" id="cat-all" value="" class="form-check-input d-none" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label for="cat-all" class="d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border w-100 fw-semibold cursor-pointer filter-label {{ !request('category') ? 'active-filter' : '' }}" style="cursor: pointer; transition: var(--transition);">
                                <span>Semua Kategori</span>
                                <i class="bi bi-check2-circle filter-check-icon"></i>
                            </label>
                        </div>
                        @foreach($categories as $cat)
                        <div class="form-check custom-radio-wrapper p-0 m-0">
                            <input type="radio" name="category" id="cat-{{ $cat->id }}" value="{{ $cat->id }}" class="form-check-input d-none" {{ request('category') == $cat->id ? 'checked' : '' }} onchange="this.form.submit()">
                            <label for="cat-{{ $cat->id }}" class="d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border w-100 cursor-pointer filter-label {{ request('category') == $cat->id ? 'active-filter' : '' }}" style="cursor: pointer; transition: var(--transition);">
                                <span>{{ $cat->name }}</span>
                                <i class="bi bi-check2-circle filter-check-icon"></i>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </form>
            </div>
        </div>

        <!-- Items -->
        <div class="col-lg-9">
            <!-- Search bar -->
            <form action="{{ route('catalog') }}" method="GET" class="mb-4">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <div class="input-group search-bar-group shadow-sm" style="border-radius: 16px; overflow: hidden;">
                    <span class="input-group-text bg-white border-end-0 px-3" style="border: 1px solid rgba(15,23,42,0.08);"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 py-3 shadow-none" placeholder="Cari barang berkualitas yang ingin Anda sewa..." value="{{ request('search') }}" style="border: 1px solid rgba(15,23,42,0.08);">
                    <button class="btn btn-accent px-4 fw-bold" type="submit">Cari</button>
                </div>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <p class="text-muted mb-0" style="font-size: 0.9rem; font-weight: 500;"><span class="fw-bold text-dark">{{ $items->total() }}</span> barang ditemukan</p>
            </div>

            <div class="row g-4">
                @forelse($items as $item)
                <div class="col-sm-6 col-md-4">
                    <div class="card item-card h-100 border-light shadow-sm">
                        <div class="img-wrapper">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                            @else
                                <div style="height: 100%; background: linear-gradient(135deg, #F1F5F9 0%, #E2E8F0 100%); display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-box-seam text-secondary" style="font-size: 3.5rem; opacity: 0.4;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <span class="text-uppercase fw-bold text-muted mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">{{ $item->category->name }}</span>
                            <h6 class="fw-bold mb-2 text-dark" style="font-size: 1rem; line-height: 1.4;">{{ $item->name }}</h6>
                            <p class="text-muted small mb-4 flex-grow-1" style="font-size: 0.85rem; line-height: 1.5;">{{ Str::limit($item->description, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <div class="price-badge">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}/hari</div>
                                    <small class="text-muted d-block mt-2" style="font-size: 0.75rem; font-weight: 500;"><i class="bi bi-check-circle-fill text-success me-1"></i>Stok: {{ $item->stock }}</small>
                                </div>
                                <a href="{{ route('items.show', $item->id) }}" class="btn btn-accent btn-sm px-3 py-2 rounded-3 shadow-none">
                                    Sewa <i class="bi bi-arrow-right-short"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5 card border-light shadow-sm p-5">
                    <i class="bi bi-search text-muted mb-3" style="font-size: 3.5rem; opacity: 0.4;"></i>
                    <h6 class="fw-bold text-dark">Tidak Ada Barang Ditemukan</h6>
                    <p class="small text-muted mb-4">Coba sesuaikan kata kunci pencarian Anda atau reset filter untuk menjelajah kembali.</p>
                    <div>
                        <a href="{{ route('catalog') }}" class="btn btn-outline-primary btn-sm px-4">Reset Semua Filter</a>
                    </div>
                </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-5">{{ $items->withQueryString()->links() }}</div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Custom Radio styling for category filters */
    .filter-label {
        border-color: rgba(15, 23, 42, 0.08) !important;
        color: var(--primary);
        font-size: 0.9rem;
    }
    .filter-label:hover {
        background: #F8FAFC;
        border-color: var(--accent) !important;
    }
    .filter-check-icon {
        opacity: 0;
        color: var(--accent);
        transition: var(--transition);
        font-size: 1.1rem;
    }
    .active-filter {
        border-color: var(--accent) !important;
        background: var(--accent-light) !important;
        color: var(--accent) !important;
        box-shadow: 0 4px 12px rgba(61, 82, 245, 0.08);
    }
    .active-filter .filter-check-icon {
        opacity: 1;
    }
    
    /* Pagination style override */
    .pagination {
        gap: 6px;
    }
    .page-item .page-link {
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 10px;
        color: var(--primary);
        font-weight: 600;
        padding: 8px 16px;
        transition: var(--transition);
    }
    .page-item .page-link:hover {
        background: var(--accent-light);
        color: var(--accent);
        border-color: var(--accent);
    }
    .page-item.active .page-link {
        background: var(--accent-gradient);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 4px 12px rgba(61, 82, 245, 0.2);
    }
</style>
@endpush
@endsection
