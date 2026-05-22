@extends('layouts.app')

@section('title', 'Peminjaman Saya - PenyediaKu')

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
                <div class="mt-2" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; min-height: 28px;">
                    <a href="{{ route('rentals.show', $rental->id) }}" class="btn btn-sm btn-outline-primary" style="font-size: 0.85rem; padding: 0.35rem 0.75rem;">Detail</a>
                    @if($rental->status === 'returned')
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary" style="font-size: 0.85rem; padding: 0.35rem 0.75rem;" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $rental->id }}">Ulasan</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Review Modal -->
    @if($rental->status === 'returned')
        <div class="modal fade" id="reviewModal{{ $rental->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">Beri Ulasan untuk {{ $rental->item->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('reviews.store', $rental->item->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="rating{{ $rental->id }}" class="form-label fw-semibold">Rating</label>
                                <select id="rating{{ $rental->id }}" name="rating" class="form-select" required>
                                    <option value="">Pilih Rating</option>
                                    <option value="5">⭐⭐⭐⭐⭐ Sangat Memuaskan (5)</option>
                                    <option value="4">⭐⭐⭐⭐ Memuaskan (4)</option>
                                    <option value="3">⭐⭐⭐ Cukup (3)</option>
                                    <option value="2">⭐⭐ Kurang (2)</option>
                                    <option value="1">⭐ Sangat Kurang (1)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="comment{{ $rental->id }}" class="form-label fw-semibold">Komentar (Opsional)</label>
                                <textarea id="comment{{ $rental->id }}" name="comment" class="form-control" rows="4" placeholder="Bagikan pengalaman Anda menyewa barang ini..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-accent">Kirim Ulasan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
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
