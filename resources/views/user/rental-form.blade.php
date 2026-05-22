@extends('layouts.app')

@section('title', 'Form Peminjaman - PenyediaKu')

@section('content')
<div class="container py-5" style="max-width:700px">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Katalog</a></li>
            <li class="breadcrumb-item"><a href="{{ route('items.show', $item->id) }}">{{ $item->name }}</a></li>
            <li class="breadcrumb-item active">Form Peminjaman</li>
        </ol>
    </nav>

    <h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Ajukan Peminjaman</h4>

    <!-- Item Summary -->
    <div class="card mb-4 p-3">
        <div class="d-flex gap-3 align-items-center">
            @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" style="width:70px;height:70px;object-fit:cover;border-radius:10px" alt="{{ $item->name }}">
            @else
                <div style="width:70px;height:70px;background:#e2e8f0;border-radius:10px;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-box-seam text-muted fs-3"></i>
                </div>
            @endif
            <div>
                <div class="text-muted small">{{ $item->category->name }}</div>
                <div class="fw-bold fs-5">{{ $item->name }}</div>
                <div class="price-badge">Rp {{ number_format($item->price_per_day, 0, ',', '.') }} / hari</div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card p-4">
        <form method="POST" action="{{ route('rentals.store', $item->id) }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('start_date') }}" required id="startDate">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required id="endDate">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jumlah Unit</label>
                    <input type="number" name="quantity" class="form-control" min="1" max="{{ $item->stock }}" value="{{ old('quantity', 1) }}" required id="quantity">
                    <small class="text-muted">Maksimal {{ $item->stock }} unit</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Estimasi Total</label>
                    <div class="form-control bg-light fw-bold text-success" id="totalEstimate">-</div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Catatan (opsional)</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Tuliskan kebutuhan atau informasi tambahan...">{{ old('notes') }}</textarea>
                </div>
                <div class="col-12">
                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Setelah pengajuan, admin akan mengkonfirmasi peminjaman kamu. Kamu akan mendapatkan kode peminjaman untuk referensi.
                    </div>
                    <button type="submit" class="btn btn-accent btn-lg w-100 fw-semibold">
                        <i class="bi bi-send me-2"></i> Ajukan Peminjaman
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const pricePerDay = {{ $item->price_per_day }};
const startInput = document.getElementById('startDate');
const endInput = document.getElementById('endDate');
const qtyInput = document.getElementById('quantity');
const total = document.getElementById('totalEstimate');

function calcTotal() {
    if (!startInput.value || !endInput.value) return;
    const start = new Date(startInput.value);
    const end = new Date(endInput.value);
    const days = Math.round((end - start) / (1000 * 60 * 60 * 24));
    if (days <= 0) { total.textContent = 'Tanggal tidak valid'; return; }
    const qty = parseInt(qtyInput.value) || 1;
    const t = days * qty * pricePerDay;
    total.textContent = 'Rp ' + t.toLocaleString('id-ID') + ' (' + days + ' hari)';
}

startInput.addEventListener('change', function() {
    endInput.min = this.value;
    calcTotal();
});
endInput.addEventListener('change', calcTotal);
qtyInput.addEventListener('input', calcTotal);
</script>
@endpush
@endsection
