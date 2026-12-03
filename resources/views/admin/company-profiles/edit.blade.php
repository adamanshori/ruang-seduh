@extends('layouts.admin')

@section('title', 'Ubah Profil Perusahaan')
@section('page-title', 'Ubah Profil Perusahaan')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.company-profiles.update', $profile) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.company-profiles._form', ['profile' => $profile])
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-coffee">Simpan Perubahan</button>
                <a href="{{ route('admin.company-profiles.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
