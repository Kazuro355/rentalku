@extends('layouts.app')

@section('title', 'Katalog Barang - RentalKu')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <!-- Filter Sidebar -->
        <div class="col-lg-3">
            <div class="card p-4 sticky-top" style="top:80px">
                <h6 class="fw-bold mb-3">Filter Kategori</h6>
                <form id="filterForm" action="{{ route('catalog') }}" method="GET">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <div class="d-flex flex-column gap-2">
                        <div>
                            <input type="radio" name="category" id="cat-all" value="" class="form-check-input me-2" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label for="cat-all" class="fw-semibold">Semua Kategori</label>
                        </div>
                        @foreach($categories as $cat)
                        <div>
                            <input type="radio" name="category" id="cat-{{ $cat->id }}" value="{{ $cat->id }}" class="form-check-input me-2" {{ request('category') == $cat->id ? 'checked' : '' }} onchange="this.form.submit()">
                            <label for="cat-{{ $cat->id }}">{{ $cat->name }}</label>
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
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari barang..." value="{{ request('search') }}">
                    <button class="btn btn-accent" type="submit"><i class="bi bi-search"></i> Cari</button>
                </div>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="text-muted mb-0">{{ $items->total() }} barang ditemukan</p>
            </div>

            <div class="row g-4">
                @forelse($items as $item)
                <div class="col-sm-6 col-md-4">
                    <div class="card item-card h-100">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                        @else
                            <div style="height:200px;background:linear-gradient(135deg,#f0f4f8,#d9e2ec);display:flex;align-items:center;justify-content:center;border-radius:16px 16px 0 0">
                                <i class="bi bi-box-seam" style="font-size:3rem;color:#94a3b8"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <span class="text-muted small mb-1">{{ $item->category->name }}</span>
                            <h6 class="fw-bold mb-1">{{ $item->name }}</h6>
                            <p class="text-muted small mb-2 flex-grow-1">{{ Str::limit($item->description, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <div class="price-badge">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}/hari</div>
                                    <small class="text-muted d-block mt-1">Stok: {{ $item->stock }}</small>
                                </div>
                                <a href="{{ route('items.show', $item->id) }}" class="btn btn-primary btn-sm">Sewa</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-search" style="font-size:3rem"></i>
                    <p class="mt-3">Tidak ada barang yang ditemukan.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-outline-primary btn-sm">Reset Filter</a>
                </div>
                @endforelse
            </div>

            <div class="mt-4">{{ $items->withQueryString()->links() }}</div>
        </div>
    </div>
</div>
@endsection
