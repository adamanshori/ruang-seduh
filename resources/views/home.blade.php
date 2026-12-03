@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="page-header text-center" style="background: linear-gradient(rgba(47,29,19,0.45), rgba(47,29,19,0.6)), url('{{ asset('images/banner.jpeg') }}') center/cover no-repeat; padding: 140px 0;">
    <div class="container">
        <h1 class="display-4 fw-bold">Selamat Datang di {{ $profile?->company_name ?? 'Ruang Seduh' }}</h1>
        <p class="lead mb-4">{{ $profile?->tagline ?? 'Tempat singgah untuk secangkir kopi dan obrolan hangat.' }}</p>
        <a href="{{ route('menu') }}" class="btn btn-coffee btn-lg">Lihat Menu</a>
    </div>
</section>

<div class="container py-5">
    <h2 class="fw-bold text-center mb-4">Menu Andalan</h2>
    <div class="row g-4">
        @foreach ($bestSellers as $menu)
        <div class="col-md-6 col-lg-3">
            <div class="card menu-card h-100 shadow-sm">
                <img src="{{ $menu->imageUrl() }}" alt="{{ $menu->name }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $menu->name }}</h5>
                    <span class="menu-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('menu') }}" class="btn btn-outline-dark">Lihat Semua Menu</a>
    </div>
</div>

@if ($featuredGalleries->isNotEmpty())
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="fw-bold text-center mb-4">Suasana &amp; Galeri</h2>
        <div class="row g-4">
            @foreach ($featuredGalleries as $gallery)
            <div class="col-md-6 col-lg-3">
                <div class="card menu-card h-100 shadow-sm">
                    <img src="{{ $gallery->imageUrl() }}" alt="{{ $gallery->title }}" class="card-img-top">
                    <div class="card-body">
                        <span class="badge badge-coffee mb-2">{{ $gallery->category }}</span>
                        <h5 class="card-title fw-bold mb-1">{{ $gallery->title }}</h5>
                        @if ($gallery->description)
                            <p class="card-text text-muted small mb-0">{{ $gallery->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('galleries.index') }}" class="btn btn-outline-dark">Lihat Semua Galeri</a>
        </div>
    </div>
</section>
@endif

@if ($latestArticles->isNotEmpty())
<div class="container py-5">
    <h2 class="fw-bold text-center mb-4">Artikel &amp; Cerita Kopi</h2>
    <div class="row g-4">
        @foreach ($latestArticles as $article)
        <div class="col-md-4">
            <div class="card menu-card h-100 shadow-sm">
                <img src="{{ $article->imageUrl('images/tentang.jpg') }}" alt="{{ $article->title }}" class="card-img-top">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge badge-coffee">{{ $article->category }}</span>
                    </div>
                    <h5 class="card-title fw-bold">{{ $article->title }}</h5>
                    <p class="card-text text-muted small flex-grow-1">{{ $article->excerpt }}</p>
                    <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-coffee btn-sm align-self-start">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('articles.index') }}" class="btn btn-outline-dark">Lihat Semua Artikel</a>
    </div>
</div>
@endif
@endsection
