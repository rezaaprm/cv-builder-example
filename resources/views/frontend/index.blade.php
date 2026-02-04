@extends('layouts.frontend')

@section('content')
<div class="row g-1">
    {{-- Tombol Pintasan ke Admin Dashboard --}}
    <div class="pb-3 mb-2">
        <a href="{{ url('dashboard') }}" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fa-solid fa-pen-to-square me-2"></i>Lihat Data
        </a>
    </div>
    <h5 class="border-bottom opacity-75 pb-3 mb-4"></h5>

    {{-- KOLOM KIRI --}}
    <div class="col-sm-4">
        {{-- Profile Card --}}
        <section class="container mb-4">


            <div class="card text shadow-sm">
                <div class="card-header text-center bg-light fw-bold">
                    {{-- Jika $profile ada dan kolom dashboard tidak kosong, tampilkan isinya --}}
                    {{-- Jika kosong atau null, tampilkan 'Nama belum diisi' --}}
                    {{ $profile->dashboard ?? 'Nama belum diisi' }}
                </div>
                <div class="card-body">
                    <img src="{{ ($profile && $profile->foto) ? asset('storage/' . $profile->foto) : asset('img/foto-profil.jpg') }}" class="img-thumbnail img-fluid mb-3" alt="Profile">

                    {{-- Cek dulu apakah $profile tidak null --}}
                    @if($profile)
                    @if($profile->location)
                    <span class="d-block mb-1"><i class="fa-solid fa-location-dot me-3"></i>{{ $profile->location }}</span>
                    @endif

                    @if($profile->phone)
                    <span class="d-block mb-1"><i class="fa-solid fa-phone me-3"></i>{{ $profile->phone }}</span>
                    @endif

                    @if($profile->email)
                    <span class="d-block mb-1"><i class="fa-solid fa-at me-3"></i>{{ $profile->email }}</span>
                    @endif
                    @else
                    {{-- Opsi: Tampilkan teks jika profil benar-benar belum dibuat di admin --}}
                    <p class="text-muted small">Data kontak belum diatur.</p>
                    @endif
                </div>
            </div>
        </section>

        {{-- Skills/Expertise Card --}}
        @if($expertises->isNotEmpty())
        <section class="container mb-4">
            <div class="card text shadow-sm">
                <div class="card-header text-center bg-transparent fw-bold">Skills & Expertise</div>
                <div class="card-body">
                    @foreach($expertises as $exp)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold" style="font-size: 0.9rem;">{{ $exp->skill_name }}</span>
                        <div class="text-dark">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="{{ $i <= $exp->level ? 'fa-solid' : 'fa-regular' }} fa-circle fa-xs"></i>
                                @endfor
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
    @endif

    {{-- KOLOM KANAN --}}
    <div class="col-sm-8">
        {{-- About Me --}}
        @if($about && $about->about_me)
        <section class="container mb-5">
            <div class="card text shadow-sm">
                <div class="card-header bg-light text-center fw-bold">About Me</div>
                <div class="card-body">
                    <p class="text-justify">{{ $about->about_me }}</p>
                </div>
            </div>
        </section>
        @endif

        {{-- Education --}}
        @if($educations->isNotEmpty())
        <section class="container mb-5">
            <div class="card text shadow-sm">
                <div class="card-header bg-transparent fw-bold">Education Level</div>
                <div class="card-body">
                    @foreach($educations as $edu)
                    <div class="mb-3 border-bottom pb-2">
                        <p class="fw-bold mb-0 text-primary">{{ $edu->education }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- Practical Experiences --}}
        @if($practicals->isNotEmpty())
        <section class="container mb-5">
            <div class="card text shadow-sm">
                <div class="card-header bg-transparent fw-bold">Practical Experiences</div>
                <div class="card-body">
                    @foreach($practicals as $prac)
                    <div class="mb-3">
                        <p class="fst-italic fw-bold mb-1">{{ $prac->practical }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- Organisational Experience --}}
        @if($organisations->isNotEmpty())
        <section class="container mb-5">
            <div class="card text shadow-sm">
                <div class="card-header bg-transparent fw-bold">Organisational Experience</div>
                <div class="card-body">
                    @foreach($organisations as $org)
                    <div class="mb-3">
                        <p class="mb-1 text-dark">{{ $org->organisational }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- Achievements --}}
        @if($achievements->isNotEmpty())
        <section class="container mb-5">
            <div class="card text shadow-sm">
                <div class="card-header bg-transparent fw-bold">Achievements & Other Experience</div>
                <div class="card-body">
                    <ul>
                        @foreach($achievements as $ach)
                        <li>{{ $ach->achievement }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
        @endif
    </div>
</div>
@endsection