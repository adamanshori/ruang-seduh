@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page-title', 'Kelola Galeri')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('admin.galleries.index') }}" class="d-flex gap-2">
        <select name="category" class="form-select" style="width: 190px;">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-dark">Filter</button>
    </form>

    <a href="{{ route('admin.galleries.create') }}" class="btn btn-coffee">+ Tambah Foto Galeri</a>
</div>

<div class="row g-3">
    @forelse ($galleries as $gallery)
        <div class="col-md-6 col-lg-4">
            <div class="card stat-card h-100 overflow-hidden">
                <img src="{{ $gallery->imageUrl() }}" alt="{{ $gallery->title }}" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge badge-coffee">{{ $gallery->category }}</span>
                        @if ($gallery->is_featured)
                            <span class="badge bg-warning text-dark">Unggulan</span>
                        @endif
                    </div>
                    <h2 class="h6 fw-bold">{{ $gallery->title }}</h2>
                    <p class="small text-muted mb-0">{{ $gallery->description ?: '-' }}</p>
                </div>
                <div class="card-footer bg-white border-0 d-flex justify-content-end gap-2 pb-3">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                    <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card stat-card">
                <div class="card-body text-center text-muted py-5">Belum ada foto di galeri.</div>
            </div>
        </div>
    @endforelse
</div>

@if ($galleries->hasPages())
    <div class="mt-4">
        {{ $galleries->links() }}
    </div>
@endif
@endsection
