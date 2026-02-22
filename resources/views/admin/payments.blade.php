{{-- payments.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Pembayaran - Admin')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Kelola Pembayaran</h4>
<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Kode Rental</th><th>Pengguna</th><th>Barang</th><th>Jumlah</th><th>Metode</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $pay)
                <tr>
                    <td><code class="small">{{ $pay->rental->rental_code }}</code></td>
                    <td>{{ $pay->rental->user->name }}</td>
                    <td>{{ $pay->rental->item->name }}</td>
                    <td>Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($pay->method) }}</td>
                    <td>
                        @if($pay->proof_image)
                            <a href="{{ asset('storage/' . $pay->proof_image) }}" target="_blank">
                                <img src="{{ asset('storage/' . $pay->proof_image) }}" style="height:40px;border-radius:4px">
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td><span class="status-{{ $pay->status === 'verified' ? 'active' : ($pay->status === 'rejected' ? 'rejected' : 'pending') }}">{{ ['pending'=>'Menunggu','verified'=>'Terverifikasi','rejected'=>'Ditolak'][$pay->status] }}</span></td>
                    <td>
                        @if($pay->status === 'pending')
                        <div class="d-flex gap-1">
                            <form method="POST" action="{{ route('admin.payments.verify', $pay->id) }}">
                                @csrf <button class="btn btn-sm btn-success" title="Verifikasi"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.payments.reject', $pay->id) }}">
                                @csrf <button class="btn btn-sm btn-danger" title="Tolak"><i class="bi bi-x-lg"></i></button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $payments->links() }}
</div>
@endsection
