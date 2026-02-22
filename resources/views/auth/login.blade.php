@extends('layouts.app')

@section('title', 'Login - RentalKu')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5" style="background:linear-gradient(135deg,#0A2540 50%,#1a3a5c)">
    <div class="card p-4 p-md-5" style="max-width:420px;width:100%">
        <div class="text-center mb-4">
            <h3 style="font-family:'Syne',sans-serif;color:var(--primary)">Rental<span style="color:var(--accent)">Ku</span></h3>
            <p class="text-muted">Masuk ke akun kamu</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
            </div>
            <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold">Masuk</button>
        </form>
        <p class="text-center mt-3 small text-muted">
            Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold" style="color:var(--accent)">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
