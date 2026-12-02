@extends('layout.app')

@section('title', 'Login')

@section('content')
    <div class="cl-login-wrap">
        <div class="cl-login-left">
            <div class="cl-login-brand">
                <img src="{{ asset('images/Logo.png') }}" alt="CoLab-Edu" height="56">
                <span>CoLab-Edu</span>
            </div>
            <h2 class="cl-h2 mb-2">CoLab-Edu mempermudah pengerjaan Guru dan Murid</h2>
            <p class="mb-0" style="font-size: 13px; color: #444;">
                CoLab-Edu menyediakan sistem manajemen tugas mandiri dan kelompok, galeri portofolio siswa,
                serta rekapitulasi nilai untuk mendukung pembelajaran yang terstruktur, transparan, dan kolaboratif.
            </p>
        </div>

        <form action="{{ route('login.store') }}" method="POST" class="cl-login-card" novalidate>
            @csrf
            <h1>Login</h1>

            <!-- Session::get mengambil session dari with controller -->
            @if (Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show cl-alert" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ Session::get('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
                </div>
            @endif
            @if (Session::get('error'))
                <div class="alert alert-danger alert-dismissible fade show cl-alert" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>{{ Session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
                </div>
            @endif

            <div class="mb-3">
                <label for="username" class="cl-label">Username</label>
                <input type="text" name="username" id="username" class="cl-input @error('username') is-invalid @enderror"
                    autocomplete="off" autofocus value="{{ old('username') }}">
                @error('username')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="cl-label">Password</label>
                <input type="password" name="password" id="password" class="cl-input @error('password') is-invalid @enderror"
                    autocomplete="off">
                @error('password')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="cl-btn">Login</button>

            {{-- galeri karya bisa diakses tanpa login --}}
            <div class="text-center mt-3">
                <a href="{{ route('karya.publik') }}" class="cl-btn-outline text-decoration-none" style="font-size: 13px;">
                    <i class="fa-solid fa-images me-1"></i>Jelajahi Galeri Karya Siswa
                </a>
            </div>
        </form>
    </div>
@endsection
