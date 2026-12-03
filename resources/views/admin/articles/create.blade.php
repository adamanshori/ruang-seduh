@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('page-title', 'Tambah Artikel / Berita')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.articles._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-coffee">Simpan Artikel</button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
