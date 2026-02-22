@extends('layouts.admin')

@section('title', 'Dashboard Admin - RentalKu')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Dashboard</h4>

<!-- Stats -->
<div class="row g-3 mb-4">
    @php
    $cards = [
        ['label'=>'Total Barang', 'value'=>$stats['total_items'], 'icon'=>'box-seam', 'color'=>'#0A2540'],
        ['label'=>'Total Pengguna', 'value'=>$stats['total_users'], 'icon'=>'people', 'color'=>'#7c3aed'],
        ['label'=>'Total Peminjaman', 'value'=>$stats['total_rentals'], 'icon'=>'calendar-check', 'color'=>'#0284c7'],
        ['label'=>'Menunggu Konfirmasi', 'value'=>$stats['pending'], 'icon'=>'clock', 'color'=>'#d97706'],
        ['label'=>'Sedang Dipinjam', 'value'=>$stats['active'], 'icon'=>'arrow-up-right-circle', 'color'=>'#059669'],
        ['label'=>'Total Pendapatan', 'value'=>'Rp '.number_format($stats['revenue'],0,',','.'), 'icon'=>'currency-dollar', 'color'=>'#FF6B35'],
    ];
    @endphp
    @foreach($cards as $card)
    <div class="col-sm-6 col-xl-4">
        <div class="card p-4">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;background:{{ $card['color'] }}20;border-radius:12px;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-{{ $card['icon'] }}" style="color:{{ $card['color'] }};font-size:1.3rem"></i>
                </div>
                <div>
                    <div class="text-muted small">{{ $card['label'] }}</div>
                    <div class="fw-bold fs-4">{{ $card['value'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Recent rentals -->
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Peminjaman Terbaru</h6>
        <a href="{{ route('admin.rentals') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pengguna</th>
                    <th>Barang</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentRentals as $r)
                <tr>
                    <td><code class="small">{{ $r->rental_code }}</code></td>
                    <td>{{ $r->user->name }}</td>
                    <td>{{ $r->item->name }}</td>
                    <td class="small">{{ $r->start_date->format('d M') }} - {{ $r->end_date->format('d M Y') }}</td>
                    <td>Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                    <td><span class="status-{{ $r->status }}">{{ ['pending'=>'Pending','approved'=>'Disetujui','active'=>'Dipinjam','returned'=>'Dikembalikan','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'][$r->status] }}</span></td>
                    <td><a href="{{ route('admin.rentals.detail', $r->id) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
