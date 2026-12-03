@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Produk / Menu</div>
                <div class="fs-2 fw-bold" style="color: var(--coffee-dark);">{{ $menuCount }}</div>
                <div class="small text-muted">{{ $bestSellerCount }} menu andalan</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Artikel / Berita</div>
                <div class="fs-2 fw-bold" style="color: var(--coffee-dark);">{{ $articleCount }}</div>
                <div class="small text-muted">{{ $publishedArticleCount }} terbit</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Foto Galeri</div>
                <div class="fs-2 fw-bold" style="color: var(--coffee-dark);">{{ $galleryCount }}</div>
                <div class="small text-muted">Dokumentasi kedai</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="text-muted small">Profil Perusahaan</div>
                <div class="fs-2 fw-bold" style="color: var(--coffee-dark);">{{ $companyProfileCount }}</div>
                <div class="small text-muted">Aktif: {{ $activeProfile?->company_name ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card stat-card mb-4">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <h2 class="h6 fw-bold mb-0">Menu Pengelolaan Sistem</h2>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-dark w-100 text-start p-3 rounded-3 h-100">
                    <div class="fw-bold">Kelola Produk / Menu</div>
                    <small class="text-muted">Tambah, ubah, hapus daftar menu dan upload foto.</small>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-dark w-100 text-start p-3 rounded-3 h-100">
                    <div class="fw-bold">Kelola Artikel / Berita</div>
                    <small class="text-muted">Publikasikan cerita kopi dan berita terbaru.</small>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-dark w-100 text-start p-3 rounded-3 h-100">
                    <div class="fw-bold">Kelola Galeri</div>
                    <small class="text-muted">Unggah foto suasana kedai dan seduhan.</small>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.company-profiles.index') }}" class="btn btn-outline-dark w-100 text-start p-3 rounded-3 h-100">
                    <div class="fw-bold">Kelola Profil Perusahaan</div>
                    <small class="text-muted">Perbarui visi, misi, jam buka, dan kontak.</small>
                </a>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('admin.reports.menus') }}" class="btn btn-coffee">
                Buka Laporan &amp; Export PDF Menu
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card stat-card h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-3">
                <h2 class="h6 fw-bold mb-0">Menu Terbaru</h2>
                <a href="{{ route('admin.menus.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Menu</th>
                                <th>Kategori</th>
                                <th class="pe-3 text-end">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMenus as $menu)
                                <tr>
                                    <td class="ps-3 fw-semibold">{{ $menu->name }}</td>
                                    <td><span class="badge badge-coffee">{{ $menu->category }}</span></td>
                                    <td class="pe-3 text-end">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data menu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card stat-card h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-3">
                <h2 class="h6 fw-bold mb-0">Artikel Terbaru</h2>
                <a href="{{ route('admin.articles.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Judul</th>
                                <th>Kategori</th>
                                <th class="pe-3 text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentArticles as $article)
                                <tr>
                                    <td class="ps-3 fw-semibold">{{ $article->title }}</td>
                                    <td>{{ $article->category }}</td>
                                    <td class="pe-3 text-end">
                                        @if ($article->is_published)
                                            <span class="badge bg-success">Terbit</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada artikel.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
