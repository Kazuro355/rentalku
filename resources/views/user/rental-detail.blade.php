@extends('layouts.app')

@section('title', 'Detail Peminjaman - RentalKu')

@section('content')
<div class="container py-5" style="max-width:700px">
    <a href="{{ route('rentals.index') }}" class="btn btn-sm btn-outline-secondary mb-4"><i class="bi bi-arrow-left"></i> Kembali</a>

    <div class="card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h5 class="fw-bold mb-1">{{ $rental->rental_code }}</h5>
                <small class="text-muted">Dibuat: {{ $rental->created_at->format('d M Y H:i') }}</small>
            </div>
            <span class="status-{{ $rental->status }} fs-6">
                @php $labels=['pending'=>'Menunggu Konfirmasi','approved'=>'Disetujui','active'=>'Sedang Dipinjam','returned'=>'Dikembalikan','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'];@endphp
                {{ $labels[$rental->status] }}
            </span>
        </div>

        <hr>

        <div class="d-flex gap-3 mb-4">
            @if($rental->item->image)
                <img src="{{ asset('storage/' . $rental->item->image) }}" style="width:80px;height:80px;object-fit:cover;border-radius:10px">
            @else
                <div style="width:80px;height:80px;background:#e2e8f0;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="bi bi-box-seam fs-3 text-muted"></i></div>
            @endif
            <div>
                <div class="fw-bold fs-5">{{ $rental->item->name }}</div>
                <div class="text-muted small">{{ $rental->item->category->name }}</div>
                <div class="mt-1">Rp {{ number_format($rental->item->price_per_day, 0, ',', '.') }}/hari</div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-6">
                <small class="text-muted">Tanggal Mulai</small>
                <div class="fw-semibold">{{ $rental->start_date->format('d M Y') }}</div>
            </div>
            <div class="col-6">
                <small class="text-muted">Tanggal Selesai</small>
                <div class="fw-semibold">{{ $rental->end_date->format('d M Y') }}</div>
            </div>
            <div class="col-6">
                <small class="text-muted">Durasi</small>
                <div class="fw-semibold">{{ $rental->duration_days }} hari</div>
            </div>
            <div class="col-6">
                <small class="text-muted">Jumlah Unit</small>
                <div class="fw-semibold">{{ $rental->quantity }} unit</div>
            </div>
            <div class="col-12">
                <small class="text-muted">Total Biaya</small>
                <div class="fw-bold fs-4 text-success">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</div>
            </div>
            @if($rental->notes)
            <div class="col-12">
                <small class="text-muted">Catatan kamu</small>
                <div>{{ $rental->notes }}</div>
            </div>
            @endif
            @if($rental->admin_notes)
            <div class="col-12">
                <small class="text-muted">Catatan Admin</small>
                <div class="alert alert-light mb-0">{{ $rental->admin_notes }}</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Payment upload -->
    @if($rental->status === 'approved')
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-3">Upload Bukti Pembayaran</h6>
            @if($rental->payment && $rental->payment->status === 'pending')
                <div class="alert alert-warning">Bukti pembayaran sudah dikirim. Menunggu verifikasi admin.</div>
            @elseif($rental->payment && $rental->payment->status === 'verified')
                <div class="alert alert-success">Pembayaran sudah terverifikasi!</div>
            @elseif($rental->payment && $rental->payment->status === 'rejected')
                <div class="alert alert-danger">Pembayaran ditolak: {{ $rental->payment->notes }}. Silakan upload ulang.</div>
            @endif

            @if(!$rental->payment || $rental->payment->status === 'rejected')
            <form method="POST" action="{{ route('rentals.payment', $rental->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Metode Pembayaran</label>
                    <select name="method" class="form-select" required>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Bukti Pembayaran</label>
                    <input type="file" name="proof_image" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-accent w-100">Upload Bukti Bayar</button>
            </form>
            @endif
        </div>
    @endif

    <!-- Actions -->
    @if($rental->status === 'pending')
    <form method="POST" action="{{ route('rentals.cancel', $rental->id) }}" onsubmit="return confirm('Batalkan peminjaman ini?')">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100">Batalkan Peminjaman</button>
    </form>
    @endif
</div>
@endsection
