@extends('layouts.app')

@section('title', $item->name . ' - PenyediaKu')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-5">
        <ol class="breadcrumb custom-breadcrumb px-3 py-2 rounded-3 bg-white border shadow-sm">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none fw-semibold"><i class="bi bi-house-door-fill me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}" class="text-decoration-none fw-semibold">Katalog</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">{{ $item->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Image Gallery Frame -->
        <div class="col-lg-6">
            <div class="position-relative p-2 bg-white border border-light rounded-4 shadow-sm" style="overflow: hidden;">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" class="img-fluid rounded-4 w-100 shadow-sm" style="max-height: 460px; object-fit: cover; transition: var(--transition);" alt="{{ $item->name }}">
                @else
                    <div class="rounded-4 d-flex flex-column align-items-center justify-content-center" style="height: 400px; background: linear-gradient(135deg, #F1F5F9 0%, #E2E8F0 100%);">
                        <i class="bi bi-box-seam text-secondary mb-3" style="font-size: 5rem; opacity: 0.3;"></i>
                        <span class="text-muted small fw-medium">Gambar Tidak Tersedia</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-6 d-flex flex-column justify-content-between">
            <div>
                <!-- Category Badge -->
                <div class="mb-3">
                    <span class="badge px-3 py-2 rounded-pill fw-bold text-uppercase" style="background: var(--accent-light); color: var(--accent); font-size: 0.75rem; letter-spacing: 0.5px; border: 1px solid rgba(99, 102, 241, 0.15)">
                        <i class="bi bi-tag-fill me-1"></i>{{ $item->category->name }}
                    </span>
                </div>
                
                <h2 class="fw-bold text-dark mb-3" style="font-family:'Syne',sans-serif; font-size: 2.2rem; letter-spacing: -0.5px;">{{ $item->name }}</h2>
                
                <!-- Price Badge -->
                <div class="mb-4">
                    <span class="price-badge fs-4 px-4 py-2 border-0 shadow-sm" style="background: var(--accent-gradient); color: #fff; border-radius: 14px; box-shadow: 0 10px 20px rgba(99,102,241,0.15);">
                        Rp {{ number_format($item->price_per_day, 0, ',', '.') }} <span style="font-size: 0.9rem; font-weight: 500; opacity: 0.85;">/ hari</span>
                    </span>
                </div>

                <!-- Description -->
                <h6 class="fw-bold text-dark mb-2">Deskripsi Produk</h6>
                <p class="text-muted mb-4" style="line-height: 1.6; font-size: 0.95rem;">{{ $item->description ?: 'Tidak ada deskripsi lengkap mengenai produk ini.' }}</p>

                <!-- Spec Grid Card -->
                <div class="card border-light shadow-sm p-4 mb-4 bg-white" style="border-radius: 18px;">
                    <div class="row g-4">
                        <div class="col-6 d-flex align-items-center">
                            <div class="icon-spec-box me-3" style="width: 48px; height: 48px; background: var(--accent2-light); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-boxes" style="font-size: 1.3rem; color: var(--accent2);"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.75rem; font-weight: 500;">Stok Tersedia</small>
                                <span class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $item->stock }} Unit</span>
                            </div>
                        </div>
                        <div class="col-6 d-flex align-items-center">
                            <div class="icon-spec-box me-3" style="width: 48px; height: 48px; background: #FEF3C7; border-radius: 12px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(217, 119, 6, 0.05);">
                                <i class="bi bi-shield-check" style="font-size: 1.3rem; color: #D97706;"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.75rem; font-weight: 500;">Kondisi Barang</small>
                                <span class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $item->condition }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Review Summary -->
                @if($item->review_count > 0)
                    <div class="card border-light shadow-sm p-4 mb-4 bg-white" style="border-radius: 18px;">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h6 class="mb-1 text-dark fw-bold">Rating & Ulasan</h6>
                                <small class="text-muted">Lihat pengalaman pengguna lain.</small>
                            </div>
                            <div class="text-end">
                                <div class="fs-4 fw-bold text-dark">{{ $item->average_rating }}</div>
                                <small class="text-muted">{{ $item->review_count }} ulasan</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-2">
                            @for ($star = 1; $star <= 5; $star++)
                                <i class="bi bi-star-fill text-warning" style="opacity: {{ $star <= round($item->average_rating) ? '1' : '0.3' }}"></i>
                            @endfor
                        </div>
                        <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">Ulasan terbaru dan rating dari pengguna PenyediaKu.</p>
                    </div>
                @else
                    <div class="card border-light shadow-sm p-4 mb-4 bg-white" style="border-radius: 18px;">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <i class="bi bi-star text-warning fs-3"></i>
                            <div>
                                <h6 class="mb-1 text-dark fw-bold">Rating & Ulasan</h6>
                                <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">Rating dan ulasan akan ditampilkan setelah ada peminjaman dan barang dikembalikan.</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Review Section -->
            <div class="mb-4">
                <div class="card border-light shadow-sm p-4 bg-white" style="border-radius: 18px;">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="mb-0 fw-bold">Ulasan Pengguna</h5>
                        <span class="badge bg-light text-dark rounded-pill">{{ $item->review_count }} Ulasan</span>
                    </div>

                    @if($item->reviews->count())
                        @foreach($item->reviews as $review)
                            <div class="mb-4 pb-4 border-bottom border-secondary-subtle">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $review->user->name }}</h6>
                                        <small class="text-muted">{{ $review->created_at->translatedFormat('j F Y') }}</small>
                                    </div>
                                    <div class="text-warning">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <i class="bi bi-star-fill" style="opacity: {{ $star <= $review->rating ? '1' : '0.3' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-muted mb-0">{{ $review->comment ?: 'Tidak ada komentar tambahan.' }}</p>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Belum ada ulasan untuk barang ini. Jadilah yang pertama menambahkan ulasan setelah menyewa.</p>
                    @endif
                </div>
            </div>

            <!-- Rental Trigger Action -->
            <div class="mt-4">
                @auth
                    <a href="{{ route('rentals.create', $item->id) }}" class="btn btn-accent btn-lg w-100 py-3 rounded-4 shadow d-flex align-items-center justify-content-center fw-bold" style="font-size: 1.05rem;">
                        <i class="bi bi-calendar-plus-fill me-2" style="font-size: 1.2rem;"></i> Ajukan Peminjaman Sekarang
                    </a>
                @else
                    <div class="alert alert-warning border border-warning-subtle d-flex align-items-center p-3 rounded-4 shadow-sm" role="alert" style="background-color: #FEF3C7; color: #78350F;">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3" style="color: #D97706;"></i>
                        <div style="font-size: 0.9rem; font-weight: 500;">
                            Silakan <a href="{{ route('login') }}" class="alert-link fw-bold text-decoration-none" style="color: var(--accent);">Login</a> atau <a href="{{ route('register') }}" class="alert-link fw-bold text-decoration-none" style="color: var(--accent);">Daftar</a> terlebih dahulu untuk mengajukan peminjaman barang ini.
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Custom Breadcrumbs styling */
    .custom-breadcrumb {
        border-color: rgba(15, 23, 42, 0.06) !important;
        font-size: 0.9rem;
    }
    .custom-breadcrumb .breadcrumb-item a {
        color: var(--accent);
        transition: var(--transition);
    }
    .custom-breadcrumb .breadcrumb-item a:hover {
        color: #4F46E5;
    }
    .custom-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        content: "\F285";
        font-family: "bootstrap-icons";
        font-size: 0.75rem;
        color: #94A3B8;
        padding: 0 8px;
    }
</style>
@endpush
@endsection
