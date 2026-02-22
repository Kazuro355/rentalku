@extends('layouts.admin')

@section('title', 'Tambah Barang - Admin')

@section('content')
<div style="max-width:600px">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.items') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <h4 class="fw-bold mb-0" style="font-family:'Syne',sans-serif">Tambah Barang Baru</h4>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card p-4">
        <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Barang *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori *</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kondisi Barang *</label>
                    <select name="condition" class="form-select" required>
                        <option value="Baru">Baru</option>
                        <option value="Sangat Baik">Sangat Baik</option>
                        <option value="Baik" selected>Baik</option>
                        <option value="Cukup Baik">Cukup Baik</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga per Hari (Rp) *</label>
                    <input type="number" name="price_per_day" class="form-control" value="{{ old('price_per_day') }}" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jumlah Stok *</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock', 1) }}" min="1" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Barang</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-accent fw-semibold px-4">
                        <i class="bi bi-check-lg me-2"></i>Simpan Barang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
