@extends('layouts.admin')

@section('title', 'Edit Barang - Admin')

@section('content')
<div style="max-width:600px">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.items') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <h4 class="fw-bold mb-0" style="font-family:'Syne',sans-serif">Edit Barang</h4>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card p-4">
        <form method="POST" action="{{ route('admin.items.update', $item->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Barang *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori *</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="available" {{ $item->status === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="unavailable" {{ $item->status === 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kondisi Barang *</label>
                    <select name="condition" class="form-select">
                        @foreach(['Baru','Sangat Baik','Baik','Cukup Baik'] as $c)
                            <option value="{{ $c }}" {{ $item->condition === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga per Hari (Rp) *</label>
                    <input type="number" name="price_per_day" class="form-control" value="{{ old('price_per_day', $item->price_per_day) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok *</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock', $item->stock) }}" min="0" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $item->description) }}</textarea>
                </div>
                <div class="col-12">
                    @if($item->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $item->image) }}" style="height:80px;border-radius:8px">
                            <small class="text-muted ms-2">Foto saat ini</small>
                        </div>
                    @endif
                    <label class="form-label fw-semibold">Ganti Foto</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-accent fw-semibold px-4">
                        <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
