@extends('layouts.app')

@section('title', 'Profile Mahasiswa')

@section('content')

<div class="container mt-5 mb-5">

    <h1 class="text-center fw-bold mb-5">
        Profile Mahasiswa
    </h1>

    <div class="card border-0 shadow-sm mx-auto"
         style="max-width: 900px; border-radius: 20px;">

        <div class="card-body p-4 p-md-5">

            {{-- Foto Profil --}}
            <div style="
                width: 270px;
                height: 270px;
                border-radius: 50%;
                overflow: hidden;
                margin: 0 auto 35px;
                border: 5px solid #0d6efd;
            ">
                <img src="{{ asset('images/profile.jpg') }}"
                     alt="Foto Profil"
                     style="
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                        object-position: center;
                        display: block;
                     ">
            </div>

            {{-- Nama Mahasiswa --}}
            <h2 class="text-center fw-bold mb-4">
                {{ $mahasiswa['nama'] }}
            </h2>

            <hr>

            {{-- Informasi Mahasiswa --}}
            <div class="mt-4 px-2">

                <div class="mb-4">
                    <strong>NIM:</strong>
                    <p class="text-muted mb-0">
                        {{ $mahasiswa['nim'] }}
                    </p>
                </div>

                <div class="mb-4">
                    <strong>Program Studi:</strong>
                    <p class="text-muted mb-0">
                        {{ $mahasiswa['prodi'] }}
                    </p>
                </div>

                <div class="mb-4">
                    <strong>Email:</strong>
                    <p class="text-muted mb-0">
                        {{ $mahasiswa['email'] }}
                    </p>
                </div>

                <div class="mb-2">
                    <strong>Kampus:</strong>
                    <p class="text-muted mb-0">
                        {{ $mahasiswa['kampus'] }}
                    </p>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
