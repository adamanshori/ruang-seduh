@extends('layouts.admin')

@section('title', 'Tambah Profil Perusahaan')
@section('page-title', 'Tambah Profil Perusahaan')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.company-profiles.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.company-profiles._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-coffee">Simpan Profil</button>
                <a href="{{ route('admin.company-profiles.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
