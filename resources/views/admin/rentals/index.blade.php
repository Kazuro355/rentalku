@extends('layouts.admin')

@section('title', 'Kelola Peminjaman - Admin')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Kelola Peminjaman</h4>

<!-- Filter -->
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('admin.rentals') }}" class="d-flex gap-2 flex-wrap">
        @foreach([''=>'Semua','pending'=>'Pending','approved'=>'Disetujui','active'=>'Dipinjam','returned'=>'Dikembalikan','rejected'=>'Ditolak'] as $val => $label)
            <a href="{{ route('admin.rentals', ['status'=>$val]) }}"
               class="btn btn-sm {{ request('status', '') == $val ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $label }}
            </a>
        @endforeach
    </form>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th><th>Pengguna</th><th>Barang</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rentals as $r)
                <tr>
                    <td><code class="small">{{ $r->rental_code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $r->user->name }}</div>
                        <small class="text-muted">{{ $r->user->phone }}</small>
                    </td>
                    <td>{{ $r->item->name }}</td>
                    <td class="small">{{ $r->start_date->format('d M') }} - {{ $r->end_date->format('d M Y') }}<br><span class="text-muted">{{ $r->duration_days }} hari, {{ $r->quantity }} unit</span></td>
                    <td class="fw-semibold">Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                    <td><span class="status-{{ $r->status }}">{{ ['pending'=>'Pending','approved'=>'Disetujui','active'=>'Dipinjam','returned'=>'Dikembalikan','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'][$r->status] }}</span></td>
                    <td><a href="{{ route('admin.rentals.detail', $r->id) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rentals->withQueryString()->links() }}
</div>
@endsection
