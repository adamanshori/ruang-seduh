@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<section class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Galeri Ruang Seduh</h1>
        <p class="mb-0">Momen hangat, sudut kedai, dan sajian terbaik kami.</p>
    </div>
</section>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="{{ route('galleries.index') }}" class="btn btn-sm {{ $category === '' ? 'btn-coffee' : 'btn-outline-dark' }}">Semua</a>
        @foreach ($categories as $cat)
            <a href="{{ route('galleries.index', ['category' => $cat]) }}" class="btn btn-sm {{ $category === $cat ? 'btn-coffee' : 'btn-outline-dark' }}">{{ $cat }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($galleries as $gallery)
        <div class="col-md-6 col-lg-4">
            <div class="card menu-card h-100 shadow-sm">
                <img src="{{ $gallery->imageUrl() }}" alt="{{ $gallery->title }}" class="card-img-top">
                <div class="card-body">
                    <span class="badge badge-coffee mb-2">{{ $gallery->category }}</span>
                    <h5 class="card-title fw-bold">{{ $gallery->title }}</h5>
                    @if ($gallery->description)
                        <p class="card-text text-muted mb-0">{{ $gallery->description }}</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">Belum ada foto di galeri.</div>
        @endforelse
    </div>
</div>
@endsection
