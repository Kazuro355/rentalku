@extends('layouts.app')

@section('title', 'Tambah Barang Penyedia - PenyediaKu')

@section('content')
<div class="container py-5">
    <div style="max-width:720px">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('provider.dashboard') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h3 class="fw-bold mb-1" style="font-family:'Syne',sans-serif">Tambah Barang</h3>
                <p class="text-muted small mb-0">Pilih kategori yang sudah tersedia. Barang akan direview admin sebelum tampil di katalog.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card p-4 border-0">
            <form method="POST" action="{{ route('provider.items.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nama Barang *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih kategori admin --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kondisi *</label>
                        <select name="condition" class="form-select" required>
                            @foreach(['Baru','Sangat Baik','Baik','Cukup Baik'] as $condition)
                                <option value="{{ $condition }}" {{ old('condition', 'Baik') === $condition ? 'selected' : '' }}>{{ $condition }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga per Hari *</label>
                        <input type="number" name="price_per_day" class="form-control" value="{{ old('price_per_day') }}" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Stok *</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', 1) }}" min="1" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi *</label>
                        <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Foto Barang</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-accent">
                            <i class="bi bi-send me-1"></i> Kirim untuk Review Admin
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
