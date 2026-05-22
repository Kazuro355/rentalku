@extends('layouts.admin')

@section('title', 'Kelola Barang - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="font-family:'Syne',sans-serif">Kelola Barang</h4>
    <a href="{{ route('admin.items.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg me-2"></i>Tambah Barang</a>
</div>

<div class="card p-4 border-0 shadow-sm" style="box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04) !important;">
    <div class="table-responsive">
        <table class="table align-middle" style="margin-bottom: 0;">
            <thead>
                <tr style="border-bottom: 2px solid rgba(30, 41, 59, 0.05);">
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Barang</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Kategori</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Pemilik</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Harga/Hari</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Stok</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Kondisi</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Status</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px; text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr style="border-bottom: 1px solid rgba(30, 41, 59, 0.04);">
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" style="width:48px;height:48px;object-fit:cover;border-radius:12px;border: 1px solid rgba(30, 41, 59, 0.08);">
                            @else
                                <div style="width:48px;height:48px;background:rgba(61, 82, 245, 0.05);border-radius:12px;display:flex;align-items:center;justify-content:center"><i class="bi bi-box-seam text-primary" style="color: var(--accent) !important; font-size: 1.1rem;"></i></div>
                            @endif
                            <div class="fw-semibold text-dark">{{ $item->name }}</div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-secondary border fw-semibold px-3 py-2" style="border-radius: 50px; border-color: rgba(30, 41, 59, 0.1) !important;">{{ $item->category->name }}</span></td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $item->owner->store_name ?? 'Admin' }}</div>
                        @if($item->owner)
                            <small class="text-muted">{{ $item->owner->name }}</small>
                        @endif
                    </td>
                    <td><span class="price-badge px-3 py-2">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</span></td>
                    <td class="fw-semibold text-dark">{{ $item->stock }} unit</td>
                    <td class="fw-semibold text-secondary">{{ $item->condition }}</td>
                    <td>
                        <span class="status-{{ $item->review_status === 'approved' ? 'active' : ($item->review_status === 'rejected' ? 'rejected' : 'pending') }}">
                            {{ ['pending'=>'Pending Review','approved'=>($item->status === 'available' ? 'Tersedia' : 'Tidak Tersedia'),'rejected'=>'Ditolak'][$item->review_status] }}
                        </span>
                        @if($item->review_notes)
                            <div class="small text-muted mt-2">{{ $item->review_notes }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                            @if($item->review_status === 'pending')
                                <form method="POST" action="{{ route('admin.items.approve', $item->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-success px-3 py-2" style="border-radius: 8px;"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.items.reject', $item->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-warning px-3 py-2" style="border-radius: 8px;"><i class="bi bi-x-lg"></i></button>
                                </form>
                            @endif
                            <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-sm btn-outline-primary px-3 py-2" style="border-radius: 8px;"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.items.destroy', $item->id) }}" onsubmit="return confirm('Hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger px-3 py-2" style="border-radius: 8px;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5">Belum ada data barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $items->links() }}
    </div>
</div>
@endsection
