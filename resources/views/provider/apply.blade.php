@extends('layouts.app')

@section('title', 'Ajukan Jadi Penyedia - PenyediaKu')

@section('content')
<div class="container py-5">
    <div class="row g-4 justify-content-center">
        <div class="col-lg-5">
            <h3 class="fw-bold mb-3" style="font-family:'Syne',sans-serif">Ajukan Jadi Penyedia</h3>
            <p class="text-muted fw-semibold" style="line-height:1.7">
                Isi data toko dan komitmen penyedia. Pengajuan akan masuk dashboard admin untuk dipilih approve atau tolak.
            </p>

            <div class="card p-4 border-0 mt-4">
                <h6 class="fw-bold mb-3">Persyaratan penyedia</h6>
                <div class="d-flex flex-column gap-3 small text-secondary fw-semibold">
                    <div><i class="bi bi-check-circle-fill text-success me-2"></i>Data akun, nomor HP, alamat, dan NIK harus valid.</div>
                    <div><i class="bi bi-check-circle-fill text-success me-2"></i>Barang yang ditambahkan adalah milik sendiri atau punya izin disewakan.</div>
                    <div><i class="bi bi-check-circle-fill text-success me-2"></i>Setiap barang wajib direview admin sebelum tampil di katalog.</div>
                    <div><i class="bi bi-check-circle-fill text-success me-2"></i>Kategori hanya bisa dibuat dan diubah oleh admin.</div>
                </div>
            </div>

            @if($latestApplication)
                <div class="alert mt-4 {{ $latestApplication->status === 'approved' ? 'alert-success' : ($latestApplication->status === 'rejected' ? 'alert-danger' : 'alert-warning') }}">
                    <div class="fw-bold mb-1">Status pengajuan terakhir: {{ ucfirst($latestApplication->status) }}</div>
                    @if($latestApplication->admin_notes)
                        <div class="small">{{ $latestApplication->admin_notes }}</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-lg-6">
            @if(auth()->user()->isProvider())
                <div class="card p-5 text-center border-0">
                    <i class="bi bi-shop text-success mb-3" style="font-size:3rem"></i>
                    <h5 class="fw-bold">Akun kamu sudah menjadi penyedia.</h5>
                    <p class="text-muted small">Kelola barang dan stok dari dashboard penyedia.</p>
                    <a href="{{ route('provider.dashboard') }}" class="btn btn-accent align-self-center">Buka Dashboard Penyedia</a>
                </div>
            @elseif($latestApplication && $latestApplication->status === 'pending')
                <div class="card p-5 text-center border-0">
                    <i class="bi bi-hourglass-split text-warning mb-3" style="font-size:3rem"></i>
                    <h5 class="fw-bold">Pengajuan sedang direview admin.</h5>
                    <p class="text-muted small mb-0">Kamu belum bisa menambahkan barang sampai admin menyetujui pengajuan ini.</p>
                </div>
            @else
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <div class="card p-4 border-0">
                    <form method="POST" action="{{ route('provider.apply.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama toko / penyedia *</label>
                            <input type="text" name="store_name" class="form-control" value="{{ old('store_name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi toko *</label>
                            <textarea name="store_description" class="form-control" rows="4" required placeholder="Ceritakan jenis barang yang ingin kamu sewakan dan area layanan.">{{ old('store_description') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pengalaman / catatan tambahan</label>
                            <textarea name="experience" class="form-control" rows="3" placeholder="Opsional">{{ old('experience') }}</textarea>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="terms" value="1" id="terms" required>
                            <label class="form-check-label small fw-semibold text-secondary" for="terms">
                                Saya menyetujui persyaratan penyedia dan siap mengikuti review admin.
                            </label>
                        </div>
                        <button class="btn btn-accent w-100 py-2">
                            <i class="bi bi-send me-1"></i> Kirim Pengajuan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
