@extends('layouts.admin')

@section('title', 'Detail Peminjaman - Admin')

@section('content')
<div style="max-width:700px">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.rentals') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <h4 class="fw-bold mb-0" style="font-family:'Syne',sans-serif">Detail Peminjaman</h4>
    </div>

    <div class="card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h6 class="fw-bold mb-0">{{ $rental->rental_code }}</h6>
                <small class="text-muted">{{ $rental->created_at->format('d M Y H:i') }}</small>
            </div>
            <span class="status-{{ $rental->status }} fs-6">{{ ['pending'=>'Menunggu','approved'=>'Disetujui','active'=>'Dipinjam','returned'=>'Dikembalikan','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'][$rental->status] }}</span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card p-3 bg-light border-0">
                    <small class="text-muted fw-semibold mb-2 d-block">DATA PEMINJAM</small>
                    <div class="fw-bold">{{ $rental->user->name }}</div>
                    <div class="small text-muted">{{ $rental->user->email }}</div>
                    <div class="small">📞 {{ $rental->user->phone }}</div>
                    <div class="small">📍 {{ $rental->user->address }}</div>
                    <div class="small">🪪 NIK: {{ $rental->user->nik }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 bg-light border-0">
                    <small class="text-muted fw-semibold mb-2 d-block">DATA BARANG</small>
                    <div class="fw-bold">{{ $rental->item->name }}</div>
                    <div class="small text-muted">{{ $rental->item->category->name }}</div>
                    <div class="small">Rp {{ number_format($rental->item->price_per_day, 0, ',', '.') }}/hari</div>
                    <div class="small">Kondisi: {{ $rental->item->condition }}</div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-4"><small class="text-muted">Mulai</small><div class="fw-bold">{{ $rental->start_date->format('d M Y') }}</div></div>
            <div class="col-4"><small class="text-muted">Selesai</small><div class="fw-bold">{{ $rental->end_date->format('d M Y') }}</div></div>
            <div class="col-4"><small class="text-muted">Durasi</small><div class="fw-bold">{{ $rental->duration_days }} hari</div></div>
            <div class="col-4"><small class="text-muted">Qty</small><div class="fw-bold">{{ $rental->quantity }} unit</div></div>
            <div class="col-8"><small class="text-muted">Total Biaya</small><div class="fw-bold fs-5 text-success">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</div></div>
            @if($rental->notes)
            <div class="col-12"><small class="text-muted">Catatan User</small><div>{{ $rental->notes }}</div></div>
            @endif
            @if($rental->admin_notes)
            <div class="col-12"><small class="text-muted">Catatan Admin</small><div class="alert alert-light py-2 mb-0">{{ $rental->admin_notes }}</div></div>
            @endif
        </div>

        <!-- Pembayaran -->
        @if($rental->payment)
        <div class="card p-3 bg-light border-0 mb-4">
            <small class="text-muted fw-semibold mb-2 d-block">PEMBAYARAN</small>
            <div class="d-flex justify-content-between">
                <span>Metode: <strong>{{ strtoupper($rental->payment->method) }}</strong></span>
                <span class="status-{{ $rental->payment->status === 'verified' ? 'active' : ($rental->payment->status === 'rejected' ? 'rejected' : 'pending') }}">
                    {{ ['pending'=>'Menunggu','verified'=>'Terverifikasi','rejected'=>'Ditolak'][$rental->payment->status] }}
                </span>
            </div>
            @if($rental->payment->proof_image)
                <a href="{{ asset('storage/' . $rental->payment->proof_image) }}" target="_blank">
                    <img src="{{ asset('storage/' . $rental->payment->proof_image) }}" class="mt-2 rounded" style="max-height:150px">
                </a>
            @endif
        </div>
        @endif

        <!-- Actions -->
        <div class="d-flex flex-wrap gap-2">
            @if($rental->status === 'pending')
                <form method="POST" action="{{ route('admin.rentals.approve', $rental->id) }}" class="flex-grow-1">
                    @csrf
                    <div class="input-group mb-2">
                        <input type="text" name="admin_notes" class="form-control" placeholder="Catatan admin (opsional)">
                        <button class="btn btn-success">✓ Setujui</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.rentals.reject', $rental->id) }}" class="flex-grow-1">
                    @csrf
                    <div class="input-group mb-2">
                        <input type="text" name="admin_notes" class="form-control" placeholder="Alasan penolakan">
                        <button class="btn btn-danger">✗ Tolak</button>
                    </div>
                </form>
            @endif

            @if($rental->status === 'approved')
                <form method="POST" action="{{ route('admin.rentals.active', $rental->id) }}">
                    @csrf <button class="btn btn-primary">Set Sedang Dipinjam</button>
                </form>
            @endif

            @if($rental->status === 'active')
                <form method="POST" action="{{ route('admin.rentals.returned', $rental->id) }}" onsubmit="return confirm('Tandai barang sudah dikembalikan?')">
                    @csrf <button class="btn btn-secondary">Tandai Dikembalikan</button>
                </form>
            @endif

            @if($rental->payment && $rental->payment->status === 'pending')
                <form method="POST" action="{{ route('admin.payments.verify', $rental->payment->id) }}">
                    @csrf <button class="btn btn-success">✓ Verifikasi Pembayaran</button>
                </form>
                <form method="POST" action="{{ route('admin.payments.reject', $rental->payment->id) }}">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="notes" class="form-control" placeholder="Alasan penolakan">
                        <button class="btn btn-danger">✗ Tolak Bayar</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
