@extends('layouts.admin')

@section('title', 'Kelola Barang - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="font-family:'Syne',sans-serif">Kelola Barang</h4>
    <a href="{{ route('admin.items.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg me-2"></i>Tambah Barang</a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th>Harga/Hari</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" style="width:42px;height:42px;object-fit:cover;border-radius:8px">
                            @else
                                <div style="width:42px;height:42px;background:#e2e8f0;border-radius:8px;display:flex;align-items:center;justify-content:center"><i class="bi bi-box-seam text-muted"></i></div>
                            @endif
                            <div class="fw-semibold">{{ $item->name }}</div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark">{{ $item->category->name }}</span></td>
                    <td><span class="price-badge">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</span></td>
                    <td>{{ $item->stock }}</td>
                    <td>{{ $item->condition }}</td>
                    <td>
                        <span class="{{ $item->status === 'available' ? 'status-active' : 'status-rejected' }}">
                            {{ $item->status === 'available' ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.items.destroy', $item->id) }}" onsubmit="return confirm('Hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
