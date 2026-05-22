@extends('layouts.admin')

@section('title', 'Dashboard Admin - RentalKu')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Dashboard</h4>

<!-- Stats -->
<div class="row g-3 mb-4">
    @php
    $cards = [
        ['label'=>'Total Barang', 'value'=>$stats['total_items'], 'icon'=>'box-seam', 'color'=>'#3D52F5'],
        ['label'=>'Total Pengguna', 'value'=>$stats['total_users'], 'icon'=>'people', 'color'=>'#7c3aed'],
        ['label'=>'Total Peminjaman', 'value'=>$stats['total_rentals'], 'icon'=>'calendar-check', 'color'=>'#0284c7'],
        ['label'=>'Menunggu Konfirmasi', 'value'=>$stats['pending'], 'icon'=>'clock', 'color'=>'#f59e0b'],
        ['label'=>'Sedang Dipinjam', 'value'=>$stats['active'], 'icon'=>'arrow-up-right-circle', 'color'=>'#10b981'],
        ['label'=>'Pengajuan Penyedia', 'value'=>$stats['provider_requests'], 'icon'=>'shop', 'color'=>'#14b8a6'],
        ['label'=>'Review Barang', 'value'=>$stats['item_reviews'], 'icon'=>'clipboard-check', 'color'=>'#f97316'],
        ['label'=>'Total Pendapatan', 'value'=>'Rp '.number_format($stats['revenue'],0,',','.'), 'icon'=>'currency-dollar', 'color'=>'#ec4899'],
    ];
    @endphp
    @foreach($cards as $card)
    <div class="col-sm-6 col-xl-4">
        <div class="card p-4 border-0" style="box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04); transition: var(--transition);">
            <div class="d-flex align-items-center gap-3">
                <div style="width:52px;height:52px;background:{{ $card['color'] }}12;border-radius:14px;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-{{ $card['icon'] }}" style="color:{{ $card['color'] }};font-size:1.4rem"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold" style="color: #64748b !important;">{{ $card['label'] }}</div>
                    <div class="fw-bold fs-4 text-dark" style="color: var(--primary) !important;">{{ $card['value'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Recent rentals -->
<div class="card p-4 border-0" style="box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04);">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0 text-dark" style="font-family:'Syne',sans-serif; color: var(--primary) !important;">Peminjaman Terbaru</h5>
        <a href="{{ route('admin.rentals') }}" class="btn btn-sm btn-outline-primary px-3 py-2">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle" style="margin-bottom: 0;">
            <thead>
                <tr style="border-bottom: 2px solid rgba(30, 41, 59, 0.05);">
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Kode</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Pengguna</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Barang</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Tanggal</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Total</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Status</th>
                    <th style="padding: 16px 8px;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentRentals as $r)
                <tr style="border-bottom: 1px solid rgba(30, 41, 59, 0.04);">
                    <td><code class="small fw-semibold text-secondary">#{{ $r->rental_code }}</code></td>
                    <td class="fw-semibold text-dark">{{ $r->user->name }}</td>
                    <td class="fw-semibold text-dark">{{ $r->item->name }}</td>
                    <td class="small text-secondary">{{ $r->start_date->format('d M') }} - {{ $r->end_date->format('d M Y') }}</td>
                    <td class="fw-bold text-dark">Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                    <td><span class="status-{{ $r->status }}">{{ ['pending'=>'Pending','approved'=>'Disetujui','active'=>'Dipinjam','returned'=>'Dikembalikan','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'][$r->status] }}</span></td>
                    <td class="text-end"><a href="{{ route('admin.rentals.detail', $r->id) }}" class="btn btn-sm btn-outline-primary px-3">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
