@extends('layouts.app')

@section('title', $article->title)

@section('content')
<section class="page-header text-center">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2">{{ $article->category }}</span>
        <h1 class="fw-bold">{{ $article->title }}</h1>
        @if ($article->published_at)
            <p class="mb-0 opacity-75">Diterbitkan pada {{ $article->published_at->format('d M Y') }}</p>
        @endif
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="{{ $article->imageUrl('images/tentang.jpg') }}" alt="{{ $article->title }}" class="w-100" style="max-height: 400px; object-fit: cover;">
                <div class="card-body p-4 p-md-5">
                    @foreach (preg_split('/\r\n\r\n|\n\n/', trim($article->content)) as $paragraph)
                        <p class="lh-lg">{{ $paragraph }}</p>
                    @endforeach

                    <div class="mt-4 pt-3 border-top">
                        <a href="{{ route('articles.index') }}" class="btn btn-outline-dark">&larr; Kembali ke Daftar Artikel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
