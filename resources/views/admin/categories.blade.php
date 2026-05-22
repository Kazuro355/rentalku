{{-- admin/categories.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Kategori - Admin')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Kelola Kategori</h4>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4 border-0 shadow-sm" style="box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04) !important;">
            <h5 class="fw-bold mb-4 text-dark" style="font-family:'Syne',sans-serif; color: var(--primary) !important;">Tambah Kategori</h5>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Nama Kategori *</label>
                    <input type="text" name="name" class="form-control px-3 py-2" style="border-radius: 8px; border-color: rgba(30,41,59,0.12);" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Icon (Bootstrap Icons name)</label>
                    <input type="text" name="icon" class="form-control px-3 py-2" style="border-radius: 8px; border-color: rgba(30,41,59,0.12);" placeholder="cth: laptop, tools, camera">
                    <small class="text-muted small">Lihat <a href="https://icons.getbootstrap.com" target="_blank" class="text-decoration-none fw-semibold">icons.getbootstrap.com</a></small>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Deskripsi</label>
                    <textarea name="description" class="form-control px-3 py-2" rows="3" style="border-radius: 8px; border-color: rgba(30,41,59,0.12);"></textarea>
                </div>
                <button type="submit" class="btn btn-accent w-100 py-2 fw-bold" style="border-radius: 50px;">Tambah Kategori</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4 border-0 shadow-sm" style="box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04) !important;">
            <h5 class="fw-bold mb-4 text-dark" style="font-family:'Syne',sans-serif; color: var(--primary) !important;">Daftar Kategori</h5>
            <div class="table-responsive">
                <table class="table align-middle" style="margin-bottom: 0;">
                    <thead>
                        <tr style="border-bottom: 2px solid rgba(30, 41, 59, 0.05);">
                            <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Nama</th>
                            <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Icon</th>
                            <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Jumlah Barang</th>
                            <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                        <tr style="border-bottom: 1px solid rgba(30, 41, 59, 0.04);">
                            <td class="fw-semibold text-dark">{{ $cat->name }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; background: rgba(61, 82, 245, 0.05); border-radius: 8px; color: var(--accent);"><i class="bi bi-{{ $cat->icon }}"></i></span>
                                    <code class="small text-secondary">{{ $cat->icon }}</code>
                                </div>
                            </td>
                            <td class="fw-semibold text-dark">{{ $cat->items_count }} barang</td>
                            <td>
                                <div class="d-flex justify-content-end">
                                    <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori ini? Semua barang di kategori ini juga akan terhapus.')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger px-3 py-2" style="border-radius: 8px;"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection