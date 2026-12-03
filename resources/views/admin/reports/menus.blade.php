@extends('layouts.admin')

@section('title', 'Laporan Produk / Menu')
@section('page-title', 'Laporan Produk / Menu')

@section('content')
<div class="card stat-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.menus') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="category" class="form-label fw-semibold">Filter Kategori</label>
                <select name="category" id="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="best_seller" value="1" id="best_seller" @checked($bestSellerOnly)>
                    <label class="form-check-label fw-semibold" for="best_seller">
                        Hanya Menu Best Seller
                    </label>
                </div>
            </div>
            <div class="col-md-4 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-outline-dark">Terapkan Filter</button>
                <a href="{{ route('admin.reports.menus.pdf', ['category' => $selectedCategory, 'best_seller' => $bestSellerOnly ? 1 : null]) }}"
                   class="btn btn-coffee" target="_blank">
                    Preview PDF
                </a>
                <a href="{{ route('admin.reports.menus.pdf', ['category' => $selectedCategory, 'best_seller' => $bestSellerOnly ? 1 : null, 'download' => 1]) }}"
                   class="btn btn-dark">
                    Download PDF
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h6 fw-bold mb-0">Data Laporan Menu ({{ $menus->count() }} item)</h2>
            <small class="text-muted">Best Seller: {{ $bestSellerCount }} item</small>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Penyajian</th>
                        <th>Status</th>
                        <th class="pe-3 text-end">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $index => $menu)
                        <tr>
                            <td class="ps-3">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $menu->name }}</td>
                            <td>{{ $menu->category }}</td>
                            <td>{{ $menu->serving }}</td>
                            <td>
                                @if ($menu->is_best_seller)
                                    <span class="badge bg-warning text-dark">Best Seller</span>
                                @else
                                    <span class="badge bg-secondary">Reguler</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada data menu untuk filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($menus->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="ps-3">Total Akumulasi Harga Menu</td>
                            <td class="pe-3 text-end">Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
