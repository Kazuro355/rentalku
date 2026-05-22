@extends('layouts.app')

@section('title', 'Login - PenyediaKu')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="card shadow-sm" style="max-width:920px; width:100%; border-radius:18px; overflow:hidden">
        <div class="row g-0">
            <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, rgba(61,82,245,0.12), rgba(16,185,129,0.03)); min-height:420px;">
                <div class="text-center p-4" style="max-width:340px">
                    <h2 style="font-family:'Syne',sans-serif; color:var(--primary);">Selamat Datang di <span style="color:var(--accent)">PenyediaKu</span></h2>
                    <p class="text-muted">Sewa barang jadi mudah. Masuk untuk mengelola peminjaman dan melihat status terbaru.</p>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="p-4 p-md-5">
                    <div class="mb-4 text-center">
                        <a href="{{ route('home') }}" class="d-inline-block mb-2" style="text-decoration:none"><h3 style="font-family:'Syne',sans-serif;color:var(--primary)">Penyedia<span style="color:var(--accent)">Ku</span></h3></a>
                        <p class="text-muted small mb-0">Masuk ke akun kamu</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control border-start-0" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control border-start-0" required placeholder="Masukkan password">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label small" for="remember">Ingat saya</label>
                            </div>
                            <div>
                                <a href="#" class="small text-decoration-none" style="color:var(--accent)">Lupa password?</a>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold mb-3">Masuk</button>
                    </form>

                    <p class="text-center mt-4 small text-muted">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold" style="color:var(--accent)">Daftar sekarang</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
