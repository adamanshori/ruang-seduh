@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('page-title', 'Tambah Produk / Menu')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.menus._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-coffee">Simpan Menu</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
