{{-- payments.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Pembayaran - Admin')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Kelola Pembayaran</h4>
<div class="card p-4 border-0 shadow-sm" style="box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04) !important;">
    <div class="table-responsive">
        <table class="table align-middle" style="margin-bottom: 0;">
            <thead>
                <tr style="border-bottom: 2px solid rgba(30, 41, 59, 0.05);">
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Kode Rental</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Pengguna</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Barang</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Jumlah</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Potongan</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Untuk Penyedia</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Dana Penyedia</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Metode</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Bukti</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Status</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px; text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $pay)
                <tr style="border-bottom: 1px solid rgba(30, 41, 59, 0.04);">
                    <td><code class="small fw-semibold text-secondary">#{{ $pay->rental->rental_code }}</code></td>
                    <td class="fw-semibold text-dark">{{ $pay->rental->user->name }}</td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $pay->rental->item->name }}</div>
                        <small class="text-muted">{{ $pay->rental->item->owner->store_name ?? 'Admin' }}</small>
                    </td>
                    <td class="fw-bold text-dark">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                    <td class="fw-bold text-danger">Rp {{ number_format($pay->service_fee, 0, ',', '.') }}</td>
                    <td class="fw-bold text-success">Rp {{ number_format($pay->provider_amount, 0, ',', '.') }}</td>
                    <td>
                        @if($pay->provider_paid_at)
                            <span class="status-active">Dikirim</span>
                            <div class="small text-muted mt-1">{{ $pay->provider_paid_at->format('d M Y H:i') }}</div>
                        @elseif($pay->status === 'verified')
                            <span class="status-pending">Ditahan</span>
                            <div class="small text-muted mt-1">Menunggu barang kembali</div>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td><span class="badge bg-light text-secondary border fw-semibold px-3 py-2" style="border-radius: 50px; border-color: rgba(30, 41, 59, 0.1) !important;">{{ strtoupper($pay->method) }}</span></td>
                    <td>
                        @if($pay->proof_image)
                            <a href="{{ asset('storage/' . $pay->proof_image) }}" target="_blank">
                                <img src="{{ asset('storage/' . $pay->proof_image) }}" style="height:48px; width:48px; object-fit:cover; border-radius:8px; border: 1px solid rgba(30, 41, 59, 0.08);">
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="status-{{ $pay->status === 'verified' ? 'active' : ($pay->status === 'rejected' ? 'rejected' : 'pending') }}">
                            {{ ['pending'=>'Menunggu','verified'=>'Terverifikasi','rejected'=>'Ditolak'][$pay->status] }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2 justify-content-end">
                            @if($pay->status === 'pending')
                                <form method="POST" action="{{ route('admin.payments.verify', $pay->id) }}" class="d-flex gap-2">
                                    @csrf
                                    <input type="number" name="service_fee" class="form-control form-control-sm" value="{{ old('service_fee', round($pay->amount * 0.1)) }}" min="0" max="{{ $pay->amount }}" style="width:110px" title="Potongan layanan">
                                    <button class="btn btn-sm btn-outline-success px-3 py-2" style="border-radius: 8px;" title="Verifikasi"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.payments.reject', $pay->id) }}">
                                    @csrf <button class="btn btn-sm btn-outline-danger px-3 py-2" style="border-radius: 8px;" title="Tolak"><i class="bi bi-x-lg"></i></button>
                                </form>
                            @else
                                <span class="text-secondary small fw-semibold">Selesai diproses</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="11" class="text-center text-muted py-5">Belum ada data pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
