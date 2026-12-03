@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Kontak</h1>
        <p class="mb-0">Kami senang mendengar dari kamu.</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Alamat</h5>
                    <p class="mb-0">{!! nl2br(e($profile?->address ?? "Jl. Cinda No. 12\nJakarta, Indonesia")) !!}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Telepon</h5>
                    <p class="mb-0">{{ $profile?->phone ?? '0812-3456-7890' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Email &amp; Sosial Media</h5>
                    <p class="mb-0">
                        {{ $profile?->email ?? 'halo@ruangseduh.test' }}<br>
                        Instagram: {{ $profile?->instagram ?? '@ruangseduh' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
