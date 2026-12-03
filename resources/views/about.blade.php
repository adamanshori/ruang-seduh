@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Tentang Kami</h1>
        <p class="mb-0">Kenali cerita di balik setiap seduhan.</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <img src="{{ $profile ? $profile->imageUrl('images/tentang.jpg') : asset('images/tentang.jpg') }}" alt="{{ $profile?->company_name ?? 'Ruang Seduh' }}" class="img-fluid rounded-4 shadow">
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold mb-3">Cerita {{ $profile?->company_name ?? 'Ruang Seduh' }}</h2>
            @if ($profile)
                @foreach (preg_split('/\r\n\r\n|\n\n/', trim($profile->about_story)) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            @else
                <p>Ruang Seduh lahir dari kecintaan pada kopi dan keinginan menghadirkan tempat yang nyaman untuk bertemu, bekerja, atau sekadar beristirahat. Kami memilih biji kopi dengan teliti dan menyeduhnya dengan sepenuh hati.</p>
                <p>Setiap menu kami racik dengan bahan segar, supaya setiap kunjungan terasa hangat dan berkesan.</p>
            @endif
        </div>
    </div>

    <div class="row g-4 mt-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Visi</h4>
                    <p class="mb-0">{{ $profile?->vision ?? 'Menjadi kedai kopi yang dikenal karena kualitas seduhan dan suasananya yang hangat.' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Misi</h4>
                    @if ($profile && count($profile->missionLines()) > 0)
                        <ul class="mb-0">
                            @foreach ($profile->missionLines() as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    @else
                        <ul class="mb-0">
                            <li>Menyajikan kopi dan hidangan berkualitas</li>
                            <li>Melayani dengan ramah dan tulus</li>
                            <li>Menjaga kenyamanan setiap pengunjung</li>
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4 text-center">
            <h4 class="fw-bold">Jam Buka</h4>
            <p class="mb-0">
                {{ $profile?->opening_hours_weekday ?? 'Senin - Jumat: 08.00 - 22.00 WIB' }}<br>
                {{ $profile?->opening_hours_weekend ?? 'Sabtu - Minggu: 09.00 - 23.00 WIB' }}
            </p>
        </div>
    </div>
</div>
@endsection
