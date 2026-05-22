@extends('layouts.admin')

@section('title', 'Pengajuan Penyedia - Admin')

@section('content')
<h4 class="fw-bold mb-4" style="font-family:'Syne',sans-serif">Pengajuan Penyedia</h4>

<div class="card p-4 border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Toko</th>
                    <th>Persyaratan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $application)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $application->user->name }}</div>
                        <div class="small text-muted">{{ $application->user->email }}</div>
                        <div class="small text-muted">{{ $application->user->phone ?? '-' }}</div>
                    </td>
                    <td style="min-width:260px">
                        <div class="fw-bold">{{ $application->store_name }}</div>
                        <div class="small text-muted">{{ $application->store_description }}</div>
                        @if($application->experience)
                            <div class="small mt-2"><span class="fw-bold">Catatan:</span> {{ $application->experience }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="small text-muted">NIK: {{ $application->user->nik ?? '-' }}</div>
                        <div class="small text-muted">Alamat: {{ $application->user->address ?? '-' }}</div>
                        <div class="small text-muted">{{ $application->terms }}</div>
                    </td>
                    <td>
                        <span class="status-{{ $application->status === 'approved' ? 'active' : ($application->status === 'rejected' ? 'rejected' : 'pending') }}">
                            {{ ['pending'=>'Pending','approved'=>'Disetujui','rejected'=>'Ditolak'][$application->status] }}
                        </span>
                        @if($application->admin_notes)
                            <div class="small text-muted mt-2">{{ $application->admin_notes }}</div>
                        @endif
                    </td>
                    <td>
                        @if($application->status === 'pending')
                            <div class="d-flex flex-column gap-2 align-items-end">
                                <form method="POST" action="{{ route('admin.provider-applications.approve', $application->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-success px-3"><i class="bi bi-check-lg me-1"></i>Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.provider-applications.reject', $application->id) }}" class="d-flex gap-2">
                                    @csrf
                                    <input type="text" name="admin_notes" class="form-control form-control-sm" placeholder="Alasan tolak">
                                    <button class="btn btn-sm btn-outline-danger px-3">Tolak</button>
                                </form>
                            </div>
                        @else
                            <div class="text-end small text-muted">{{ optional($application->reviewed_at)->format('d M Y H:i') }}</div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">Belum ada pengajuan penyedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $applications->links() }}</div>
</div>
@endsection
