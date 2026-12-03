@extends('layouts.app')

@section('title', 'Menu Kami')

@section('content')
<section class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Menu Kami</h1>
        <p class="mb-0">Seduhan dan hidangan pilihan, dibuat dengan sepenuh hati.</p>
    </div>
</section>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="{{ route('menu') }}" class="btn btn-sm {{ $category === '' ? 'btn-coffee' : 'btn-outline-dark' }}">Semua</a>
        @foreach ($categories as $cat)
            <a href="{{ route('menu', ['category' => $cat]) }}" class="btn btn-sm {{ $category === $cat ? 'btn-coffee' : 'btn-outline-dark' }}">{{ $cat }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($menus as $menu)
        <div class="col-md-6 col-lg-4">
            <div class="card menu-card h-100 shadow-sm">
                <img src="{{ $menu->imageUrl() }}" alt="{{ $menu->name }}" class="card-img-top">
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge badge-coffee">{{ $menu->category }}</span>
                        @if ($menu->serving !== '-')
                            <span class="badge bg-secondary">{{ $menu->serving }}</span>
                        @endif
                        @if ($menu->is_best_seller)
                            <span class="badge bg-warning text-dark">Best Seller</span>
                        @endif
                    </div>
                    <h5 class="card-title fw-bold">{{ $menu->name }}</h5>
                    <p class="card-text text-muted">{{ $menu->description }}</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <span class="menu-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">Belum ada menu.</div>
        @endforelse
    </div>
</div>
@endsection
