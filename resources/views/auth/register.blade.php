@extends('layouts.app')

@section('title', 'Daftar - PenyediaKu')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="card shadow-sm" style="max-width:920px; width:100%; border-radius:18px; overflow:hidden">
        <div class="row g-0">
            <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, rgba(61,82,245,0.12), rgba(16,185,129,0.03)); min-height:520px;">
                <div class="text-center p-4" style="max-width:340px">
                    <h2 style="font-family:'Syne',sans-serif; color:var(--primary);">Mulai petualanganmu di <span style="color:var(--accent)">PenyediaKu</span></h2>
                    <p class="text-muted">Daftar sekarang untuk dapat meminjam barang dengan mudah dan cek status sewa secara real-time.</p>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="p-4 p-md-5">
                    <div class="mb-4 text-center">
                        <a href="{{ route('home') }}" class="d-inline-block mb-2" style="text-decoration:none"><h3 style="font-family:'Syne',sans-serif;color:var(--primary)">Penyedia<span style="color:var(--accent)">Ku</span></h3></a>
                        <p class="text-muted small mb-0">Buat akun baru untuk mulai sewa barang</p>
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
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-person"></i></span>
                                    <input type="text" name="name" class="form-control border-start-0" value="{{ old('name') }}" required placeholder="Nama lengkap">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control border-start-0" value="{{ old('email') }}" required placeholder="name@example.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. HP</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">NIK (16 digit)</label>
                                <input type="text" name="nik" class="form-control" maxlength="16" value="{{ old('nik') }}" required placeholder="1234567890123456">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea name="address" class="form-control" rows="2" required placeholder="Alamat lengkap">{{ old('address') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control border-start-0" required placeholder="Password">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-check2-circle"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control border-start-0" required placeholder="Konfirmasi password">
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold">Daftar Sekarang</button>
                            </div>
                        </div>
                    </form>

                    <p class="text-center mt-4 small text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold" style="color:var(--accent)">Masuk di sini</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
