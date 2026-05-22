@extends('layouts.app')

@section('title', 'Dashboard Penyedia - PenyediaKu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="font-family:'Syne',sans-serif">Dashboard Penyedia</h3>
            <p class="text-muted small mb-0">Kelola barang milik kamu. Kategori tetap dikelola admin.</p>
        </div>
        <a href="{{ route('provider.items.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
        </a>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Total Barang', $stats['total'], 'box-seam', '#3D52F5'],
            ['Menunggu Review', $stats['pending'], 'clock', '#F59E0B'],
            ['Disetujui', $stats['approved'], 'check-circle', '#10B981'],
            ['Pesanan Masuk', $stats['order_pending_units'], 'bell', '#F97316', $stats['order_pending'] . ' transaksi'],
            ['Sudah Dibayar', $stats['paid_units'], 'credit-card', '#0EA5E9', $stats['paid_orders'] . ' transaksi'],
        ] as $card)
        @php [$label, $value, $icon, $color, $caption] = array_pad($card, 5, null); @endphp
        <div class="col-sm-6 col-lg-3">
            <div class="card p-4 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:48px;height:48px;border-radius:14px;background:{{ $color }}14;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-{{ $icon }}" style="color:{{ $color }};font-size:1.25rem"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">{{ $label }}</div>
                        <div class="fs-4 fw-bold">{{ $value }}</div>
                        @if($caption)
                            <small class="text-muted">{{ $caption }}</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card p-4 border-0 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1" style="font-family:'Syne',sans-serif">Pesanan Penyedia</h5>
        <p class="text-muted small mb-0">Approve dulu supaya user bisa lanjut pembayaran. Setelah admin verifikasi pembayaran, atur estimasi pengiriman di sini.</p>
            </div>
            <div class="text-end">
                <div class="text-muted small fw-semibold">Penghasilan Sudah Dikirim</div>
                <div class="fs-4 fw-bold text-success">Rp {{ number_format($stats['earnings'], 0, ',', '.') }}</div>
                <small class="text-muted">Ditahan: Rp {{ number_format($stats['held_earnings'], 0, ',', '.') }}</small>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Barang</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $rental)
                    <tr>
                        <td><code>#{{ $rental->rental_code }}</code></td>
                        <td>
                            <div class="fw-bold">{{ $rental->user->name }}</div>
                            <small class="text-muted">{{ $rental->start_date->format('d M') }} - {{ $rental->end_date->format('d M Y') }}</small>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $rental->item->name }}</div>
                            <small class="text-muted">{{ $rental->quantity }} unit</small>
                        </td>
                        <td>
                            <div class="fw-bold">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</div>
                            @if($rental->payment && $rental->payment->status === 'verified')
                                @if($rental->payment->provider_paid_at)
                                    <small class="text-success">Sudah dikirim: Rp {{ number_format($rental->payment->provider_amount, 0, ',', '.') }}</small>
                                @else
                                    <small class="text-warning">Ditahan: Rp {{ number_format($rental->payment->provider_amount, 0, ',', '.') }}</small>
                                @endif
                            @endif
                        </td>
                        <td>
                            <span class="status-{{ $rental->provider_status === 'approved' ? 'active' : ($rental->provider_status === 'rejected' ? 'rejected' : 'pending') }}">
                                {{ ['none'=>'-','pending'=>'Menunggu ACC','approved'=>'Disetujui','rejected'=>'Ditolak'][$rental->provider_status] }}
                            </span>
                            @if($rental->delivery_status === 'ready_to_ship')
                                <div class="small text-info fw-bold mt-2">Pembayaran approved admin</div>
                            @elseif($rental->delivery_status === 'shipped')
                                <div class="small text-success fw-bold mt-2">Dikirim, estimasi {{ $rental->delivery_estimate_days }} hari</div>
                            @endif
                            @if($rental->return_proof_image)
                                <div class="small text-primary fw-bold mt-2">Bukti pengembalian diterima</div>
                            @endif
                            @if($rental->provider_return_confirmed_at && $rental->status === 'active')
                                <div class="small text-primary fw-bold mt-2">Menunggu ACC admin untuk pengembalian</div>
                            @endif
                        </td>
                        <td>
                            @if($rental->provider_status === 'pending')
                                <div class="d-flex flex-wrap gap-2 justify-content-end">
                                    <form method="POST" action="{{ route('provider.rentals.approve', $rental->id) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>ACC</button>
                                    </form>
                                    <form method="POST" action="{{ route('provider.rentals.reject', $rental->id) }}" class="d-flex gap-2">
                                        @csrf
                                        <input type="text" name="provider_notes" class="form-control form-control-sm" placeholder="Alasan">
                                        <button class="btn btn-sm btn-outline-danger">Tolak</button>
                                    </form>
                                </div>
                            @elseif($rental->delivery_status === 'ready_to_ship')
                                <form method="POST" action="{{ route('provider.rentals.delivery', $rental->id) }}" class="d-flex flex-column gap-2">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="delivery_estimate_days" class="form-control" min="1" max="30" placeholder="Estimasi hari" required>
                                        <span class="input-group-text">hari</span>
                                    </div>
                                    <input type="text" name="delivery_notes" class="form-control form-control-sm" placeholder="Catatan pengiriman">
                                    <button class="btn btn-sm btn-accent">Set Pengiriman</button>
                                </form>
                            @else
                                <div class="text-end small text-muted mb-2">{{ $rental->payment ? ucfirst($rental->payment->status) : ucfirst($rental->status) }}</div>
                                @if($rental->return_proof_image)
                                    <a href="{{ asset('storage/' . $rental->return_proof_image) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-image me-1"></i> Bukti Kembali
                                    </a>
                                    @if($rental->return_notes)
                                        <div class="small text-muted mt-2 text-end">{{ $rental->return_notes }}</div>
                                    @endif
                                @endif
                                @if($rental->status === 'active' && !$rental->provider_return_confirmed_at)
                                    <form method="POST" action="{{ route('provider.rentals.confirm-return', $rental->id) }}" class="d-flex flex-column gap-2">
                                        @csrf
                                        <input type="text" name="return_notes" class="form-control form-control-sm" placeholder="Catatan pengembalian">
                                        <button class="btn btn-sm btn-outline-success">Info Admin Barang Kembali</button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-4 border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Review</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" style="width:48px;height:48px;object-fit:cover;border-radius:12px">
                                @else
                                    <div style="width:48px;height:48px;border-radius:12px;background:#f1f5f9;display:flex;align-items:center;justify-content:center">
                                        <i class="bi bi-box-seam text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-bold">{{ $item->name }}</div>
                                    <small class="text-muted">{{ $item->condition }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->category->name }}</td>
                        <td class="fw-bold">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                        <td>{{ $item->stock }} unit</td>
                        <td>
                            <span class="status-{{ $item->review_status === 'approved' ? 'active' : ($item->review_status === 'rejected' ? 'rejected' : 'pending') }}">
                                {{ ['pending'=>'Pending','approved'=>'Disetujui','rejected'=>'Ditolak'][$item->review_status] }}
                            </span>
                            @if($item->review_notes)
                                <div class="small text-muted mt-2">{{ $item->review_notes }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('provider.items.edit', $item->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('provider.items.destroy', $item->id) }}" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            Belum ada barang. Mulai tambahkan barang yang ingin kamu sewakan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $items->links() }}</div>
    </div>
</div>
@endsection
