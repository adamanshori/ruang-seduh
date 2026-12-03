@extends('layouts.admin')

@section('title', 'Kelola Profil Perusahaan')
@section('page-title', 'Kelola Profil Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Profil yang aktif akan ditampilkan pada halaman Beranda, Tentang Kami, dan Kontak.</p>
    <a href="{{ route('admin.company-profiles.create') }}" class="btn btn-coffee">+ Tambah Profil</a>
</div>

<div class="card stat-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Foto</th>
                        <th>Nama Perusahaan</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($profiles as $profile)
                        <tr>
                            <td class="ps-3">
                                <img src="{{ $profile->imageUrl('images/tentang.jpg') }}" alt="{{ $profile->company_name }}" class="table-thumb">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $profile->company_name }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($profile->tagline, 60) }}</small>
                            </td>
                            <td>
                                <div>{{ $profile->phone }}</div>
                                <small class="text-muted">{{ $profile->email }}</small>
                            </td>
                            <td>
                                @if ($profile->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.company-profiles.edit', $profile) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    <form method="POST" action="{{ route('admin.company-profiles.destroy', $profile) }}" onsubmit="return confirm('Yakin ingin menghapus profil ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data profil perusahaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($profiles->hasPages())
        <div class="card-footer bg-white border-0">
            {{ $profiles->links() }}
        </div>
    @endif
</div>
@endsection
