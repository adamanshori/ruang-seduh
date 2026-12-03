@extends('layouts.app')

@section('title', 'Artikel & Berita')

@section('content')
<section class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Artikel &amp; Berita</h1>
        <p class="mb-0">Cerita seputar kopi, edukasi seduhan, dan kabar dari Ruang Seduh.</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        @forelse ($articles as $article)
        <div class="col-md-6 col-lg-4">
            <div class="card menu-card h-100 shadow-sm">
                <img src="{{ $article->imageUrl('images/tentang.jpg') }}" alt="{{ $article->title }}" class="card-img-top">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span class="badge badge-coffee">{{ $article->category }}</span>
                        <small class="text-muted">{{ $article->published_at?->format('d M Y') }}</small>
                    </div>
                    <h5 class="card-title fw-bold">{{ $article->title }}</h5>
                    <p class="card-text text-muted flex-grow-1">{{ $article->excerpt }}</p>
                    <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-coffee btn-sm align-self-start">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">Belum ada artikel yang diterbitkan.</div>
        @endforelse
    </div>

    @if ($articles->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
