@extends('layouts.app')

@section('title', $item->name . ' - RentalKu')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Katalog</a></li>
            <li class="breadcrumb-item active">{{ $item->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-6">
            @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" class="img-fluid rounded-4 w-100" style="max-height:400px;object-fit:cover" alt="{{ $item->name }}">
            @else
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="height:400px;background:linear-gradient(135deg,#f0f4f8,#d9e2ec)">
                    <i class="bi bi-box-seam" style="font-size:6rem;color:#94a3b8"></i>
                </div>
            @endif
        </div>
        <div class="col-lg-6">
            <span class="badge bg-primary mb-2">{{ $item->category->name }}</span>
            <h2 class="fw-bold" style="font-family:'Syne',sans-serif">{{ $item->name }}</h2>
            <div class="mb-3">
                <span class="price-badge fs-5">Rp {{ number_format($item->price_per_day, 0, ',', '.') }} / hari</span>
            </div>
            <p class="text-muted">{{ $item->description ?: 'Tidak ada deskripsi.' }}</p>
            <div class="card p-3 mb-4">
                <div class="row g-2">
                    <div class="col-6">
                        <small class="text-muted">Stok Tersedia</small>
                        <div class="fw-bold">{{ $item->stock }} unit</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Kondisi</small>
                        <div class="fw-bold">{{ $item->condition }}</div>
                    </div>
                </div>
            </div>

            @auth
                <a href="{{ route('rentals.create', $item->id) }}" class="btn btn-accent btn-lg w-100">
                    <i class="bi bi-calendar-plus me-2"></i> Ajukan Peminjaman
                </a>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <a href="{{ route('login') }}" class="fw-bold">Login</a> atau <a href="{{ route('register') }}" class="fw-bold">Daftar</a> untuk meminjam barang ini.
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
