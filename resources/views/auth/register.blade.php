@extends('layouts.app')

@section('title', 'Daftar - RentalKu')

@section('content')
<div class="d-flex align-items-center justify-content-center py-5" style="background:linear-gradient(135deg,#0A2540 50%,#1a3a5c);min-height:100vh">
    <div class="card p-4 p-md-5" style="max-width:520px;width:100%">
        <div class="text-center mb-4">
            <h3 style="font-family:'Syne',sans-serif;color:var(--primary)">Rental<span style="color:var(--accent)">Ku</span></h3>
            <p class="text-muted">Buat akun baru</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">No. HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">NIK (16 digit)</label>
                    <input type="text" name="nik" class="form-control" maxlength="16" value="{{ old('nik') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="address" class="form-control" rows="2" required>{{ old('address') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold">Daftar Sekarang</button>
                </div>
            </div>
        </form>
        <p class="text-center mt-3 small text-muted">
            Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold" style="color:var(--accent)">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
