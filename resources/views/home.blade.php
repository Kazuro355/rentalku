@extends('layouts.app')

@section('content')
<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <p class="text-uppercase fw-semibold mb-2" style="color:var(--accent);letter-spacing:2px;font-size:.85rem">Platform Sewa Barang #1</p>
                <h1>Sewa Barang <span>Kapanpun</span><br>Dimanapun Kamu Butuh</h1>
                <p class="mt-3 mb-4" style="color:rgba(255,255,255,.8);font-size:1.1rem">
                    Temukan ribuan barang siap sewa dengan harga terjangkau. Prosesnya mudah, cepat, dan terpercaya.
                </p>
                <form action="{{ route('catalog') }}" method="GET">
                    <div class="search-box">
                        <input type="text" name="search" placeholder="Cari barang yang ingin kamu sewa...">
                        <button type="submit" class="btn btn-accent px-4">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </form>
                <div class="mt-4 d-flex gap-4">
                    <div>
                        <div class="fw-bold fs-4 text-white">500+</div>
                        <div style="color:rgba(255,255,255,.6);font-size:.85rem">Barang Tersedia</div>
                    </div>
                    <div style="border-left:1px solid rgba(255,255,255,.2);padding-left:24px">
                        <div class="fw-bold fs-4 text-white">1000+</div>
                        <div style="color:rgba(255,255,255,.6);font-size:.85rem">Peminjaman Sukses</div>
                    </div>
                    <div style="border-left:1px solid rgba(255,255,255,.2);padding-left:24px">
                        <div class="fw-bold fs-4 text-white">98%</div>
                        <div style="color:rgba(255,255,255,.6);font-size:.85rem">Kepuasan Pelanggan</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div style="width:300px;height:300px;background:rgba(255,107,53,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-box-seam" style="font-size:8rem;color:var(--accent);opacity:.8"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5">
    <div class="container">
        <h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Telusuri Kategori</h4>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('catalog') }}" class="category-pill {{ !request('category') ? 'active' : '' }}">
                <i class="bi bi-grid me-1"></i> Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('catalog', ['category' => $cat->id]) }}" class="category-pill">
                @if($cat->icon)<i class="bi bi-{{ $cat->icon }} me-1"></i>@endif
                {{ $cat->name }}
                <span class="badge bg-light text-secondary ms-1">{{ $cat->items_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Items -->
<section class="pb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0" style="font-family:'Syne',sans-serif">Barang Terbaru</h4>
            <a href="{{ route('catalog') }}" class="btn btn-outline-primary btn-sm">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @forelse($items as $item)
            <div class="col-sm-6 col-md-4 col-lg-3">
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
                        <h6 class="fw-bold mb-2">{{ $item->name }}</h6>
                        <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($item->description, 60) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price-badge">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}/hari</span>
                            <a href="{{ route('items.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-box-seam" style="font-size:3rem"></i>
                <p class="mt-2">Belum ada barang tersedia.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- How it works -->
<section class="py-5" style="background:#fff">
    <div class="container">
        <h4 class="fw-bold text-center mb-5" style="font-family:'Syne',sans-serif">Cara Kerja RentalKu</h4>
        <div class="row g-4 text-center">
            @foreach([
                ['bi-search','Cari Barang','Telusuri katalog dan temukan barang yang kamu butuhkan'],
                ['bi-calendar-check','Pilih Tanggal','Tentukan tanggal mulai dan selesai peminjaman'],
                ['bi-send','Ajukan Peminjaman','Submit form dan tunggu konfirmasi dari admin'],
                ['bi-box-seam','Terima Barang','Barang siap kamu gunakan sesuai periode yang dipilih'],
            ] as $i => [$icon, $title, $desc])
            <div class="col-sm-6 col-lg-3">
                <div class="p-4">
                    <div style="width:64px;height:64px;background:var(--accent);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                        <i class="bi bi-{{ $icon }}" style="font-size:1.6rem;color:#fff"></i>
                    </div>
                    <div class="fw-bold mb-1 fs-5" style="color:var(--accent)">0{{ $i+1 }}</div>
                    <h6 class="fw-bold">{{ $title }}</h6>
                    <p class="text-muted small">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
