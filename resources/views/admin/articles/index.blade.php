@extends('layouts.admin')

@section('title', 'Kelola Artikel / Berita')
@section('page-title', 'Kelola Artikel / Berita')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('admin.articles.index') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" style="width: 240px;" placeholder="Cari judul artikel...">
        <button type="submit" class="btn btn-outline-dark">Cari</button>
    </form>

    <a href="{{ route('admin.articles.create') }}" class="btn btn-coffee">+ Tambah Artikel</a>
</div>

<div class="card stat-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td class="ps-3">
                                <img src="{{ $article->imageUrl('images/tentang.jpg') }}" alt="{{ $article->title }}" class="table-thumb">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $article->title }}</div>
                                <small class="text-muted">/{{ $article->slug }}</small>
                            </td>
                            <td>{{ $article->category }}</td>
                            <td>
                                @if ($article->is_published)
                                    <span class="badge bg-success">Terbit</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>{{ $article->published_at?->format('d/m/Y') ?? '-' }}</td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($articles->hasPages())
        <div class="card-footer bg-white border-0">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
