<header class="cl-topbar">
    <div class="d-flex align-items-center gap-2">
        @auth
            <button class="btn btn-sm d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
                aria-controls="sidebarMenu" aria-expanded="false" aria-label="Buka menu">
                <i class="fa-solid fa-bars fs-4"></i>
            </button>
        @endauth
        <a href="{{ Auth::check() ? route('beranda') : route('login') }}" class="cl-brand">
            <img src="{{ asset('images/Logo.png') }}" alt="CoLab-Edu" height="26">
            <span class="cl-brand-text">CoLab-Edu</span>
        </a>
    </div>

    <div class="cl-title">{{ $title }}</div>

    <div class="d-flex align-items-center justify-content-end gap-3">
        @auth
            <a href="{{ route('logout') }}" class="cl-btn cl-btn-top">Logout</a>
            @if (Auth::user()->role == 'murid')
                {{-- avatar murid bisa diklik menuju halaman profil siswa --}}
                <a href="{{ route('profil.show', Auth::id()) }}" title="Profil Saya" class="text-decoration-none">
                    @if (Auth::user()->foto_profil)
                        <img src="{{ Auth::user()->foto_profil }}" alt="Foto {{ Auth::user()->nama_lengkap }}"
                            style="width: 34px; height: 34px; border-radius: 50%; object-fit: cover;">
                    @else
                        <span class="cl-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</span>
                    @endif
                </a>
            @else
                <span class="cl-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</span>
            @endif
        @else
            <a href="{{ route('karya.publik') }}" class="cl-btn cl-btn-top">Galeri Karya</a>
            <a href="{{ route('login') }}" class="cl-btn cl-btn-gray cl-btn-md">Masuk</a>
        @endauth
    </div>
</header>
