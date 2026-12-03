@extends('layouts.admin')

@section('title', 'Ubah Menu')
@section('page-title', 'Ubah Produk / Menu')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.menus.update', $menu) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.menus._form', ['menu' => $menu])
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-coffee">Simpan Perubahan</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
