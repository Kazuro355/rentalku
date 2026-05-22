@extends('layouts.admin')

@section('title', 'Kelola Pengguna - Admin')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Kelola Pengguna</h4>
<div class="card p-4 border-0 shadow-sm" style="box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.04) !important;">
    <div class="table-responsive">
        <table class="table align-middle" style="margin-bottom: 0;">
            <thead>
                <tr style="border-bottom: 2px solid rgba(30, 41, 59, 0.05);">
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Nama</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Email</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Role</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">No. HP</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">NIK</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px;">Total Peminjaman</th>
                    <th style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 16px 8px; text-align: right;">Bergabung</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr style="border-bottom: 1px solid rgba(30, 41, 59, 0.04);">
                    <td class="fw-semibold text-dark">{{ $user->name }}</td>
                    <td class="text-secondary">{{ $user->email }}</td>
                    <td>
                        <span class="{{ $user->isProvider() ? 'status-active' : 'status-returned' }}">
                            {{ $user->isProvider() ? 'Penyedia' : 'User' }}
                        </span>
                    </td>
                    <td class="fw-semibold text-secondary">{{ $user->phone ?? '-' }}</td>
                    <td><code class="small fw-semibold text-secondary" style="background: rgba(30, 41, 59, 0.05); padding: 4px 10px; border-radius: 6px;">{{ $user->nik ?? '-' }}</code></td>
                    <td class="fw-semibold text-dark">{{ $user->rentals_count }} peminjaman</td>
                    <td class="small text-secondary text-end">{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">Belum ada pengguna terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
