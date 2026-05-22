@extends('layouts.app')

@push('styles')
<style>
    .provider-flow {
        background: #f7f6f2;
        border-top: 1px solid rgba(30, 41, 59, 0.06);
        border-bottom: 1px solid rgba(30, 41, 59, 0.06);
    }

    .provider-flow-shell {
        overflow-x: auto;
        padding-bottom: 10px;
    }

    .provider-flow-board {
        --user-line: #96948b;
        --provider-line: #6a9d61;
        --admin-line: #b36f6f;
        position: relative;
        display: grid;
        grid-template-columns: 170px 1fr 170px 1fr 170px;
        grid-template-rows: 36px 26px 51px 28px 51px 51px 49px 28px 51px 40px 51px 28px 51px;
        min-width: 730px;
        column-gap: 0;
        align-items: center;
        max-width: 880px;
        margin: 0 auto;
    }

    .flow-lane,
    .flow-node {
        position: relative;
        z-index: 2;
        border-radius: 8px;
        text-align: center;
        line-height: 1.2;
    }

    .flow-lane {
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 14px;
        font-weight: 800;
    }

    .flow-user {
        background: #f5f1ea;
        border: 1px solid #bdb8ad;
        color: #3f3c38;
    }

    .flow-provider {
        background: #dff5ee;
        border: 1px solid #75bcae;
        color: #095d57;
    }

    .flow-admin {
        background: #eeeeff;
        border: 1px solid #aaa1f6;
        color: #36319b;
    }

    .flow-node {
        min-height: 51px;
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 500;
        background: #f8f5ef;
        border: 1px solid #bdb8ad;
        color: #504c46;
    }

    .flow-node strong {
        display: block;
        margin-bottom: 3px;
        font-size: 14px;
        font-weight: 800;
    }

    .node-provider {
        background: #dff8f0;
        border-color: #71bdaa;
        color: #08645d;
    }

    .node-admin {
        background: #eeeeff;
        border-color: #aaa1f6;
        color: #4b44c1;
    }

    .flow-line {
        position: relative;
        z-index: 1;
        pointer-events: none;
    }

    .flow-v {
        width: 1px;
        height: 100%;
        justify-self: center;
        background: var(--user-line);
    }

    .flow-v-provider {
        background: var(--provider-line);
    }

    .flow-v-dashed {
        width: 0;
        border-left: 2px dashed #d6d2ca;
    }

    .flow-h {
        width: 100%;
        height: 0;
        align-self: center;
        border-top: 2px solid var(--provider-line);
    }

    .flow-h-dashed {
        border-top: 2px dashed #d6d2ca;
    }

    .flow-h-reject {
        border-top: 2px dashed var(--admin-line);
    }

    .flow-label {
        position: relative;
        z-index: 3;
        justify-self: center;
        align-self: start;
        margin-top: -10px;
        padding: 0 6px;
        background: #f7f6f2;
        color: #514c45;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
    }

    .arrow-down::after,
    .arrow-left::after {
        content: "";
        position: absolute;
        width: 7px;
        height: 7px;
        border-right: 1.7px solid currentColor;
        border-bottom: 1.7px solid currentColor;
    }

    .arrow-down {
        color: var(--user-line);
    }

    .flow-v-provider.arrow-down {
        color: var(--provider-line);
    }

    .arrow-down::after {
        left: 50%;
        bottom: -1px;
        transform: translateX(-50%) rotate(45deg);
    }

    .arrow-left {
        color: var(--provider-line);
    }

    .arrow-left::after {
        left: -1px;
        top: -5px;
        transform: rotate(135deg);
    }

    .arrow-reject {
        color: var(--admin-line);
    }

    @media (max-width: 767.98px) {
        .provider-flow-board {
            grid-template-columns: 170px 45px 170px 45px 170px;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-7">
                <p class="text-uppercase fw-bold mb-3" style="color:var(--accent); letter-spacing: 2px; font-size: 0.85rem;">
                    <i class="bi bi-star-fill me-2"></i>Platform Sewa Barang #1 Terpercaya
                </p>
                <h1>Sewa Barang <span>Kapanpun</span><br>Dimanapun Kamu Butuh</h1>
                <p class="mt-3 mb-4" style="color: #475569; font-size: 1.15rem; font-weight: 500; max-width: 580px; line-height: 1.6;">
                    Temukan ribuan produk premium siap sewa dengan harga terjangkau. Proses instan, pembayaran aman, dan jaminan kualitas terbaik.
                </p>
                <form action="{{ route('catalog') }}" method="GET" class="mb-4">
                    <div class="search-box">
                        <i class="bi bi-search text-muted me-2" style="font-size: 1.2rem;"></i>
                        <input type="text" name="search" placeholder="Cari kamera, tenda, alat elektronik, sepeda...">
                        <button type="submit" class="btn btn-accent px-4 py-2">
                            Cari Barang
                        </button>
                    </div>
                </form>
                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="{{ auth()->check() ? (auth()->user()->isProvider() ? route('provider.dashboard') : route('provider.apply')) : route('login') }}" class="btn btn-outline-primary">
                        <i class="bi bi-shop me-1"></i> Jadi Penyedia
                    </a>
                    <a href="{{ route('catalog') }}" class="btn btn-accent">
                        <i class="bi bi-grid me-1"></i> Lihat Katalog
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-5 mt-4">
                    <div>
                        <div class="fw-extrabold fs-2 text-dark" style="font-family:'Syne',sans-serif;">500+</div>
                        <div style="color: #64748B; font-size: 0.85rem; font-weight: 600;">Barang Premium</div>
                    </div>
                    <div style="border-left: 1px solid rgba(15, 23, 42, 0.08); padding-left: 30px;">
                        <div class="fw-extrabold fs-2 text-dark" style="font-family:'Syne',sans-serif;">1,200+</div>
                        <div style="color: #64748B; font-size: 0.85rem; font-weight: 600;">Penyewaan Sukses</div>
                    </div>
                    <div style="border-left: 1px solid rgba(15, 23, 42, 0.08); padding-left: 30px;">
                        <div class="fw-extrabold fs-2 text-dark" style="font-family:'Syne',sans-serif;">99.4%</div>
                        <div style="color: #64748B; font-size: 0.85rem; font-weight: 600;">Ulasan Positif</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center position-relative">
                <div class="position-absolute" style="width: 320px; height: 320px; background: radial-gradient(circle, rgba(99, 102, 241, 0.12) 0%, transparent 70%); filter: blur(30px); top: -20px; z-index: 1;"></div>
                <div class="card p-4 text-center border-0 position-relative" style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(15, 23, 42, 0.05) !important; border-radius: 30px; width: 320px; height: 320px; display: flex; align-items: center; justify-content: center; z-index: 2; box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.08) !important;">
                    <div style="width: 140px; height: 140px; background: var(--accent-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(99,102,241,0.25);">
                        <i class="bi bi-box-seam" style="font-size: 5rem; color: #fff;"></i>
                    </div>
                    <div class="mt-4">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold" style="font-size: 0.75rem;">
                            <span class="spinner-grow spinner-grow-sm me-1" role="status" aria-hidden="true" style="width: 8px; height: 8px;"></span> Siap Sewa
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-white border-bottom border-light">
    <div class="container">
        <h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif; letter-spacing: -0.5px;">Telusuri Kategori</h4>
        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('catalog') }}" class="category-pill {{ !request('category') ? 'active' : '' }}">
                <i class="bi bi-grid me-1"></i> Semua Kategori
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('catalog', ['category' => $cat->id]) }}" class="category-pill">
                @if($cat->icon)<i class="bi bi-{{ $cat->icon }} me-2"></i>@endif
                {{ $cat->name }}
                <span class="badge bg-light-subtle text-secondary ms-1 px-2 py-1 rounded-pill" style="font-size: 0.75rem; border: 1px solid rgba(0,0,0,0.05)">{{ $cat->items_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Items -->
<section class="py-5" style="background: #F8FAFC;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h4 class="fw-bold mb-1" style="font-family:'Syne',sans-serif; letter-spacing: -0.5px;">Barang Sewa Terbaru</h4>
                <p class="text-muted small mb-0">Barang-barang premium berkualitas tinggi yang baru ditambahkan.</p>
            </div>
            <a href="{{ route('catalog') }}" class="btn btn-outline-primary">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @forelse($items as $item)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card item-card h-100">
                    <div class="img-wrapper">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                        @else
                            <div style="height: 100%; background: linear-gradient(135deg, #F1F5F9 0%, #E2E8F0 100%); display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-box-seam text-secondary" style="font-size: 3.5rem; opacity: 0.4;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <span class="text-uppercase fw-bold text-muted small mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">{{ $item->category->name }}</span>
                        <h6 class="fw-bold mb-2 text-dark" style="font-size: 1rem; line-height: 1.4;">{{ $item->name }}</h6>
                        <p class="text-muted small mb-4 flex-grow-1" style="font-size: 0.85rem; line-height: 1.5;">{{ Str::limit($item->description, 65) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price-badge">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}/hari</span>
                            <a href="{{ route('items.show', $item->id) }}" class="btn btn-sm btn-outline-primary px-3">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted card p-5 border-light">
                <i class="bi bi-box-seam mb-3" style="font-size: 3.5rem; color: var(--accent); opacity: 0.4;"></i>
                <h6 class="fw-bold text-dark">Belum Ada Barang Tersedia</h6>
                <p class="small mb-0">Silakan kembali lagi nanti untuk melihat katalog barang terbaru.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Provider Flow -->
<section id="alur-penyedia" class="provider-flow py-5">
    <div class="container py-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-2" style="font-family:'Syne',sans-serif; letter-spacing: -0.5px;">Cara User Jadi Penyedia</h4>
                <p class="text-muted small mb-0" style="max-width: 560px;">Alur ini menjelaskan proses upgrade akun user sampai barang penyedia tampil di katalog.</p>
            </div>
            @guest
                <a href="{{ route('login') }}" class="btn btn-accent">
                    <i class="bi bi-person-plus me-1"></i> Masuk untuk Jadi Penyedia
                </a>
            @else
                <a href="{{ auth()->user()->isProvider() ? route('provider.dashboard') : route('provider.apply') }}" class="btn btn-accent">
                    <i class="bi bi-shop me-1"></i> {{ auth()->user()->isProvider() ? 'Dashboard Penyedia' : 'Ajukan Jadi Penyedia' }}
                </a>
            @endguest
        </div>

        <div class="provider-flow-shell">
            <div class="provider-flow-board" aria-label="Alur user menjadi penyedia">
                <div class="flow-lane flow-user" style="grid-column:1; grid-row:1;"><i class="bi bi-person-fill"></i> User</div>
                <div class="flow-lane flow-provider" style="grid-column:3; grid-row:1;"><i class="bi bi-shop"></i> Penyedia</div>
                <div class="flow-lane flow-admin" style="grid-column:5; grid-row:1;"><i class="bi bi-key-fill"></i> Admin</div>

                <div class="flow-node" style="grid-column:1; grid-row:3;"><strong>Daftar akun</strong><span>Role: user (default)</span></div>
                <div class="flow-line flow-v arrow-down" style="grid-column:1; grid-row:4;"></div>
                <div class="flow-node" style="grid-column:1; grid-row:5;"><strong>Ajukan upgrade</strong><span>Form nama toko, dll</span></div>

                <div class="flow-line flow-h flow-h-dashed" style="grid-column:2 / 5; grid-row:5;"></div>
                <div class="flow-node node-admin" style="grid-column:5; grid-row:5;"><strong>Review pengajuan</strong><span>Approve / tolak</span></div>

                <div class="flow-node node-provider" style="grid-column:3; grid-row:6;"><strong>Jadi penyedia &check;</strong><span>Dashboard aktif</span></div>
                <div class="flow-line flow-h arrow-left" style="grid-column:4; grid-row:6;"></div>
                <div class="flow-label" style="grid-column:4; grid-row:6;">approve</div>

                <div class="flow-line flow-v flow-v-dashed" style="grid-column:5; grid-row:6;"></div>
                <div class="flow-line flow-h flow-h-reject arrow-left arrow-reject" style="grid-column:2 / 5; grid-row:7;"></div>
                <div class="flow-label" style="grid-column:5; grid-row:7; justify-self:start; margin-left:6px;">tolak</div>

                <div class="flow-line flow-v flow-v-provider arrow-down" style="grid-column:3; grid-row:7;"></div>
                <div class="flow-node node-provider" style="grid-column:3; grid-row:8;"><strong>Tambah barang</strong><span>Status: pending review</span></div>
                <div class="flow-line flow-h flow-h-dashed" style="grid-column:4; grid-row:8;"></div>
                <div class="flow-node node-admin" style="grid-column:5; grid-row:8;"><strong>Review barang</strong><span>Approve / tolak</span></div>

                <div class="flow-line flow-v flow-v-provider arrow-down" style="grid-column:3; grid-row:9;"></div>
                <div class="flow-node node-provider" style="grid-column:3; grid-row:10;"><strong>Tampil di katalog</strong><span>User bisa sewa</span></div>
                <div class="flow-line flow-h arrow-left" style="grid-column:4; grid-row:9;"></div>
                <div class="flow-label" style="grid-column:4; grid-row:9;">approve</div>

                <div class="flow-line flow-v flow-v-dashed" style="grid-column:1; grid-row:11;"></div>
                <div class="flow-line flow-h flow-h-dashed" style="grid-column:2; grid-row:11;"></div>
                <div class="flow-node" style="grid-column:1; grid-row:12;"><strong>User menyewa</strong><span>Notif ke penyedia</span></div>
                <div class="flow-line flow-h flow-h-dashed" style="grid-column:2; grid-row:12;"></div>
                <div class="flow-node node-provider" style="grid-column:3; grid-row:12;"><strong>Lihat pesanan</strong><span>Pantau stok & rental</span></div>
            </div>
        </div>
    </div>
</section>

<!-- How it works -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h4 class="fw-bold mb-2" style="font-family:'Syne',sans-serif; letter-spacing: -0.5px;">Cara Kerja RentalKu</h4>
            <p class="text-muted small" style="max-width: 480px; margin: 0 auto;">Peminjaman barang kini lebih mudah, cepat, transparan, dan terpercaya dengan empat langkah praktis.</p>
        </div>
        <div class="row g-4 text-center">
            @foreach([
                ['search','Cari Barang','Telusuri katalog lengkap kami dan pilih barang berkualitas yang paling cocok untuk kebutuhan Anda.', '#3D52F5', 'rgba(61, 82, 245, 0.08)', 'rgba(61, 82, 245, 0.1)'],
                ['calendar-check','Pilih Tanggal','Tentukan durasi dan tanggal mulai sewa sesuai keinginan secara fleksibel.', '#10B981', '#ECFDF5', 'rgba(16, 185, 129, 0.1)'],
                ['send','Ajukan Sewa','Lakukan pembayaran bukti transfer lalu kirim pengajuan sewa untuk diverifikasi instan oleh admin.', '#F59E0B', '#FEF3C7', 'rgba(245, 158, 11, 0.1)'],
                ['box-seam','Terima Barang','Barang siap Anda gunakan sesuai jadwal periode sewa yang telah disepakati bersama.', '#475569', '#F1F5F9', 'rgba(71, 85, 105, 0.1)'],
            ] as $i => [$icon, $title, $desc, $color, $bgColor, $shadowColor])
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 p-4 h-100" style="background: transparent;">
                    <div class="step-icon-box" style="width:72px; height:72px; background:{{ $bgColor }}; border-radius:22px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; box-shadow: 0 8px 20px {{ $shadowColor }}; border: 1px solid rgba(255, 255, 255, 0.05); transition: var(--transition);">
                        <i class="bi bi-{{ $icon }}" style="font-size:1.8rem; color:{{ $color }}"></i>
                    </div>
                    <div class="fw-extrabold mb-1 fs-5" style="color:{{ $color }}; font-family: 'Syne', sans-serif;">0{{ $i+1 }}</div>
                    <h6 class="fw-bold text-dark mb-2" style="font-size: 1.05rem;">{{ $title }}</h6>
                    <p class="text-muted small mb-0" style="font-size: 0.85rem; line-height: 1.5;">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
