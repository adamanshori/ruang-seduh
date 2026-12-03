@extends('layouts.admin')

@section('title', 'Kelola Produk / Menu')
@section('page-title', 'Kelola Produk / Menu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('admin.menus.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" style="width: 220px;" placeholder="Cari nama menu...">
        <select name="category" class="form-select" style="width: 170px;">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-dark">Filter</button>
    </form>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.menus') }}" class="btn btn-outline-dark">Laporan PDF</a>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-coffee">+ Tambah Menu</a>
    </div>
</div>

<div class="card stat-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Penyajian</th>
                        <th>Harga</th>
                        <th>Best Seller</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td class="ps-3">
                                <img src="{{ $menu->imageUrl() }}" alt="{{ $menu->name }}" class="table-thumb">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $menu->name }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($menu->description, 60) }}</small>
                            </td>
                            <td><span class="badge badge-coffee">{{ $menu->category }}</span></td>
                            <td>{{ $menu->serving }}</td>
                            <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td>
                                @if ($menu->is_best_seller)
                                    <span class="badge bg-warning text-dark">Ya</span>
                                @else
                                    <span class="badge bg-secondary">Tidak</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($menus->hasPages())
        <div class="card-footer bg-white border-0">
            {{ $menus->links() }}
        </div>
    @endif
</div>
@endsection
