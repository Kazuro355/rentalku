@extends('layouts.admin')

@section('title', 'Ulasan - Admin RentalKu')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Ulasan Pelanggan</h1>
        <p class="text-muted mb-0">Kelola dan lihat semua rating serta komentar yang masuk.</p>
    </div>
</div>

<div class="card p-4">
    @if($reviews->count())
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>User</th>
                        <th>Barang</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr class="align-top border-top">
                            <td class="py-3">
                                <div class="fw-semibold">{{ $review->user->name }}</div>
                                <div class="text-muted small">{{ $review->user->email }}</div>
                            </td>
                            <td class="py-3">
                                <div class="fw-semibold">{{ $review->item->name }}</div>
                                <div class="text-muted small">{{ $review->item->category->name ?? 'Tidak tersedia' }}</div>
                            </td>
                            <td class="py-3">
                                <div class="d-flex gap-1 text-warning">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <i class="bi bi-star-fill" style="opacity: {{ $star <= $review->rating ? '1' : '0.3' }}"></i>
                                    @endfor
                                </div>
                            </td>
                            <td class="py-3" style="max-width: 320px;">
                                <div class="text-muted" style="line-height: 1.55;">{{ $review->comment ?: '-' }}</div>
                            </td>
                            <td class="py-3 text-muted small">{{ $review->created_at->translatedFormat('j F Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $reviews->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-chat-left-text fs-1 text-muted mb-3"></i>
            <p class="mb-0 text-muted">Belum ada ulasan masuk. Ulasan akan tampil setelah pengguna mengirim rating atau komentar.</p>
        </div>
    @endif
</div>
@endsection
