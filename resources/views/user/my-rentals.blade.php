@extends('layouts.app')

@section('title', 'Peminjaman Saya - RentalKu')

@section('content')
<div class="container py-5">
    <h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Peminjaman Saya</h4>

    @forelse($rentals as $rental)
    <div class="card mb-3 p-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex gap-3 align-items-center">
                    @if($rental->item->image)
                        <img src="{{ asset('storage/' . $rental->item->image) }}" style="width:60px;height:60px;object-fit:cover;border-radius:10px">
                    @else
                        <div style="width:60px;height:60px;background:#e2e8f0;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="bi bi-box-seam text-muted"></i></div>
                    @endif
                    <div>
                        <div class="fw-bold">{{ $rental->item->name }}</div>
                        <small class="text-muted">Kode: {{ $rental->rental_code }}</small><br>
                        <small class="text-muted">{{ $rental->start_date->format('d M Y') }} - {{ $rental->end_date->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2 text-center">
                <div class="fw-bold">{{ $rental->duration_days }} hari</div>
                <small class="text-muted">{{ $rental->quantity }} unit</small>
            </div>
            <div class="col-md-2 text-center">
                <div class="fw-bold">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</div>
            </div>
            <div class="col-md-2 text-center">
                <span class="status-{{ $rental->status }}">
                    @php
                        $labels = ['pending'=>'Menunggu','approved'=>'Disetujui','active'=>'Dipinjam','returned'=>'Dikembalikan','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'];
                    @endphp
                    {{ $labels[$rental->status] ?? $rental->status }}
                </span>
                <div class="mt-2">
                    <a href="{{ route('rentals.show', $rental->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5 text-muted">
        <i class="bi bi-box-seam" style="font-size:4rem"></i>
        <p class="mt-3">Kamu belum memiliki peminjaman.</p>
        <a href="{{ route('catalog') }}" class="btn btn-accent">Mulai Sewa Sekarang</a>
    </div>
    @endforelse

    {{ $rentals->links() }}
</div>
@endsection
