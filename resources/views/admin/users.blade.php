@extends('layouts.admin')

@section('title', 'Kelola Pengguna - Admin')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Kelola Pengguna</h4>
<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Nama</th><th>Email</th><th>No. HP</th><th>NIK</th><th>Total Peminjaman</th><th>Bergabung</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td><code class="small">{{ $user->nik ?? '-' }}</code></td>
                    <td>{{ $user->rentals_count }} peminjaman</td>
                    <td class="small text-muted">{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengguna terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection
