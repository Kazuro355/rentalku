@extends('layouts.admin')

@section('title', 'Pengembalian Dana Penyedia - Admin')

@section('content')
<div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="font-family:'Syne',sans-serif">Pengembalian Dana Penyedia</h4>
        <p class="text-muted small mb-0">Pantau dana tertahan per barang dan proses dana yang sudah siap dikirim ke penyedia.</p>
    </div>
    <form method="GET" action="{{ route('admin.provider-payouts') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari kode, user, barang" style="width:240px">
        <select name="status" class="form-select" style="width:190px">
            <option value="">Semua dana tertahan</option>
            <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Siap dikirim</option>
            <option value="waiting" {{ request('status') === 'waiting' ? 'selected' : '' }}>Menunggu kembali</option>
        </select>
        <button class="btn btn-accent"><i class="bi bi-funnel me-1"></i> Filter</button>
    </form>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['Dana Tertahan', $stats['held_total'], 'wallet2', '#3D52F5'],
        ['Siap Dikirim', $stats['ready_total'], 'send-check', '#10B981'],
        ['Menunggu Barang', $stats['waiting_total'], 'hourglass-split', '#F59E0B'],
        ['Sudah Dikirim', $stats['paid_total'], 'check2-circle', '#64748B'],
    ] as $card)
        @php [$label, $value, $icon, $color] = $card; @endphp
        <div class="col-sm-6 col-xl-3">
            <div class="card p-4 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:46px;height:46px;border-radius:14px;background:{{ $color }}14;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-{{ $icon }}" style="font-size:1.2rem;color:{{ $color }}"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">{{ $label }}</div>
                        <div class="fs-5 fw-bold">Rp {{ number_format($value, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card p-4 border-0 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Ringkasan Per Barang</h6>
        <span class="text-muted small">{{ $itemSummaries->count() }} barang punya dana tertahan</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Penyedia</th>
                    <th>Transaksi</th>
                    <th>Unit</th>
                    <th>Dana Tertahan</th>
                    <th>Siap Dikirim</th>
                    <th>Menunggu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemSummaries as $summary)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $summary['item']->name }}</div>
                            <small class="text-muted">{{ $summary['item']->category->name ?? '-' }}</small>
                        </td>
                        <td>{{ $summary['item']->owner->store_name ?? $summary['item']->owner->name ?? '-' }}</td>
                        <td>{{ $summary['transactions'] }}</td>
                        <td>{{ $summary['units'] }} unit</td>
                        <td class="fw-bold">Rp {{ number_format($summary['held_total'], 0, ',', '.') }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($summary['ready_total'], 0, ',', '.') }}</td>
                        <td class="fw-bold text-warning">Rp {{ number_format($summary['waiting_total'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada dana penyedia yang sedang ditahan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card p-4 border-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Detail Dana Tertahan</h6>
        <span class="text-muted small">Klik proses saat penyedia sudah info barang kembali.</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Barang</th>
                    <th>Peminjam</th>
                    <th>Periode</th>
                    <th>Dana Penyedia</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $pay)
                    <tr>
                        <td><code>#{{ $pay->rental->rental_code }}</code></td>
                        <td>
                            <div class="fw-bold">{{ $pay->rental->item->name }}</div>
                            <small class="text-muted">{{ $pay->rental->item->owner->store_name ?? $pay->rental->item->owner->name ?? '-' }}</small>
                        </td>
                        <td>{{ $pay->rental->user->name }}</td>
                        <td>
                            <div>{{ $pay->rental->start_date->format('d M') }} - {{ $pay->rental->end_date->format('d M Y') }}</div>
                            <small class="text-muted">{{ $pay->rental->quantity }} unit</small>
                        </td>
                        <td class="fw-bold text-success">Rp {{ number_format($pay->provider_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($pay->rental->provider_return_confirmed_at || $pay->rental->status === 'returned')
                                <span class="status-active">Siap dikirim</span>
                                @if($pay->rental->provider_return_confirmed_at)
                                    <div class="small text-muted mt-1">Info penyedia: {{ $pay->rental->provider_return_confirmed_at->format('d M Y H:i') }}</div>
                                @else
                                    <div class="small text-muted mt-1">Barang sudah returned</div>
                                @endif
                            @else
                                <span class="status-pending">Menunggu barang kembali</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($pay->rental->provider_return_confirmed_at || $pay->rental->status === 'returned')
                                <form method="POST" action="{{ route('admin.rentals.returned', $pay->rental->id) }}" onsubmit="return confirm('ACC pengembalian barang dan kirim dana ke penyedia?')">
                                    @csrf
                                    <button class="btn btn-sm btn-success">
                                        <i class="bi bi-send-check me-1"></i> Proses Dana
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.rentals.detail', $pay->rental->id) }}" class="btn btn-sm btn-outline-secondary">
                                    Detail
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">Tidak ada dana tertahan sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $payments->links() }}</div>
</div>
@endsection
