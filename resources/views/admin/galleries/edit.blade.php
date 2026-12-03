@extends('layouts.admin')

@section('title', 'Ubah Foto Galeri')
@section('page-title', 'Ubah Foto Galeri')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.galleries._form', ['gallery' => $gallery])
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-coffee">Simpan Perubahan</button>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
