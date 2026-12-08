@extends('layout.app')

@section('title', 'Login')

@php
    // banner login diambil otomatis dari gambar pertama di public/images (selain logo)
    $bannerFile = null;
    $daftarGambar = [];
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        foreach (glob(public_path('images/*.' . $ext)) ?: [] as $file) {
            $daftarGambar[] = basename($file);
        }
    }
    sort($daftarGambar);
    foreach ($daftarGambar as $nama) {
        if (in_array(strtolower($nama), ['logo.png', 'logo.svg'])) continue;
        $bannerFile = $nama;
        break;
    }
@endphp

@section('content')
    <div class="cl-login-hero" style="background-image: url('{{ $bannerFile ? asset('images/' . $bannerFile) : '' }}');">
        <div class="cl-login-wrap">
            {{-- kanan: kartu login mengambang --}}
            <form action="{{ route('login.store') }}" method="POST" class="cl-login-card" novalidate>
                @csrf
                <h1>Masuk ke Akun</h1>
                <p class="mb-4" style="font-size: 13px; color: var(--cl-muted);">Gunakan username dan password yang diberikan sekolah.</p>

                {{-- Session::get mengambil session dari with controller --}}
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
                    <div class="cl-search">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="username" id="username" class="cl-input @error('username') is-invalid @enderror"
                            autocomplete="off" autofocus placeholder="Masukkan username" value="{{ old('username') }}">
                    </div>
                    @error('username')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="cl-label">Password</label>
                    <div class="cl-search cl-pass-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="password" class="cl-input @error('password') is-invalid @enderror"
                            autocomplete="off" placeholder="Masukkan password">
                        <button type="button" class="cl-pass-toggle" data-target="#password" aria-label="Tampilkan password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="cl-btn">Masuk</button>

                <div class="text-center mt-3">
                    <a href="{{ route('karya.publik') }}" style="font-size: 12.5px; color: var(--cl-blue);">
                        Lihat galeri karya tanpa login <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // tampilkan / sembunyikan password
        $('.cl-pass-toggle').on('click', function () {
            var $input = $($(this).data('target'));
            var tampil = $input.attr('type') === 'password';
            $input.attr('type', tampil ? 'text' : 'password');
            $(this).find('i').toggleClass('fa-eye', tampil).toggleClass('fa-eye-slash', ! tampil);
        });
    </script>
@endpush
