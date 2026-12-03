@extends('layouts.admin')

@section('title', 'Ubah Artikel')
@section('page-title', 'Ubah Artikel / Berita')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.articles._form', ['article' => $article])
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-coffee">Simpan Perubahan</button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
