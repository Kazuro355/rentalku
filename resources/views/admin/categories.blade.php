{{-- admin/categories.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Kategori - Admin')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Kelola Kategori</h4>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Tambah Kategori</h6>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Icon (Bootstrap Icons name)</label>
                    <input type="text" name="icon" class="form-control" placeholder="cth: laptop, tools, camera">
                    <small class="text-muted">Lihat <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a></small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-accent w-100">Tambah Kategori</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Daftar Kategori</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>Nama</th><th>Icon</th><th>Jumlah Barang</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                        <tr>
                            <td class="fw-semibold">{{ $cat->name }}</td>
                            <td><i class="bi bi-{{ $cat->icon }}"></i> <code class="small">{{ $cat->icon }}</code></td>
                            <td>{{ $cat->items_count }} barang</td>
                            <td>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori ini? Semua barang di kategori ini juga akan terhapus.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
