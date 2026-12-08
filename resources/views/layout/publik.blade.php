<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script>
        // tema dipasang sebelum CSS dimuat supaya tidak berkedip saat mode gelap
        (function () {
            var tema = localStorage.getItem('cl-tema');
            if (tema !== 'dark' && tema !== 'light') {
                tema = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            document.documentElement.setAttribute('data-theme', tema);
        })();
    </script>

    <title>@yield('title', config('sekolah.tagline')) - {{ config('sekolah.nama') }}</title>
    <meta name="description" content="@yield('deskripsi', config('sekolah.deskripsi'))">
    <meta property="og:title" content="@yield('title', config('sekolah.nama')) - {{ config('sekolah.nama') }}">
    <meta property="og:description" content="@yield('deskripsi', config('sekolah.deskripsi'))">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('sekolah.nama') }}">

    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    @php $versiCss = @filemtime(public_path('css/colab-edu.css')); @endphp
    <link rel="stylesheet" href="{{ asset('css/colab-edu.css') }}?v={{ $versiCss ?: time() }}" />
    @stack('styles')
</head>
<body class="cl-pub-body">
    <header class="cl-pub-topbar">
        <div class="container">
            <div class="cl-pub-bar">
                <a href="{{ route('situs.beranda') }}" class="cl-brand">
                    <img src="{{ asset('images/Logo.png') }}" alt="Logo {{ config('sekolah.nama') }}">
                    <span class="cl-brand-text">{{ config('sekolah.nama') }}</span>
                </a>

                <nav class="cl-pub-nav collapse d-lg-flex" id="navPublik">
                    <a href="{{ route('situs.beranda') }}" class="{{ request()->routeIs('situs.beranda') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('situs.profil') }}" class="{{ request()->routeIs('situs.profil') ? 'active' : '' }}">Profil</a>
                    <a href="{{ route('situs.guru') }}" class="{{ request()->routeIs('situs.guru') ? 'active' : '' }}">Guru</a>
                    <a href="{{ route('situs.berita') }}" class="{{ request()->routeIs('situs.berita', 'situs.berita.show') ? 'active' : '' }}">Berita &amp; Agenda</a>
                    <a href="{{ route('karya.publik') }}" class="{{ request()->routeIs('karya.publik*') ? 'active' : '' }}">Galeri Karya</a>
                    <a href="{{ route('situs.dokumen') }}" class="{{ request()->routeIs('situs.dokumen') ? 'active' : '' }}">Dokumen</a>
                </nav>

                <div class="cl-pub-aksi">
                    <button type="button" id="tombolTema" class="cl-btn-tema" title="Ganti tema gelap/terang" aria-label="Ganti tema">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                    <button class="cl-btn-nav-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navPublik" aria-controls="navPublik" aria-expanded="false" aria-label="Buka menu">
                        <i class="fa-solid fa-bars fs-5"></i>
                    </button>
                    @auth
                        <a href="{{ route('beranda') }}" class="cl-btn cl-btn-md">
                            <i class="fa-solid fa-gauge-high"></i>Buka Aplikasi
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="cl-btn cl-btn-md">
                            <i class="fa-solid fa-right-to-bracket"></i>Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="cl-pub-main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="cl-pub-footer">
        <div class="container">
            <div class="cl-pub-footer-grid">
                <div>
                    <a href="{{ route('situs.beranda') }}" class="cl-brand mb-3">
                        <img src="{{ asset('images/Logo.png') }}" alt="Logo {{ config('sekolah.nama') }}">
                        <span class="cl-brand-text">{{ config('sekolah.nama') }}</span>
                    </a>
                    <p>{{ config('sekolah.tagline') }} {{ config('sekolah.jenis') }} yang menempatkan karya siswa sebagai bukti belajar.</p>
                    <div class="d-flex gap-2 mt-3">
                        @foreach (config('sekolah.sosial', []) as $nama => $tautan)
                            @if (! empty($tautan))
                                <a href="{{ $tautan }}" target="_blank" rel="noopener noreferrer"
                                    aria-label="{{ ucfirst($nama) }}" style="display: inline-flex;">
                                    <span class="cl-tag"><i class="fa-brands fa-{{ $nama }}"></i></span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div>
                    <h4>Halaman</h4>
                    <a href="{{ route('situs.profil') }}">Profil Sekolah</a>
                    <a href="{{ route('situs.guru') }}">Direktori Guru</a>
                    <a href="{{ route('situs.berita') }}">Berita</a>
                    <a href="{{ route('situs.berita', ['kategori' => 'agenda']) }}">Agenda</a>
                </div>

                <div>
                    <h4>Informasi</h4>
                    <a href="{{ route('karya.publik') }}">Galeri Karya Siswa</a>
                    <a href="{{ route('situs.dokumen') }}">Unduhan Dokumen</a>
                    <a href="{{ route('situs.privasi') }}">Kebijakan Privasi</a>
                    @guest
                        <a href="{{ route('login') }}">Masuk Aplikasi</a>
                    @else
                        <a href="{{ route('beranda') }}">Buka Aplikasi</a>
                    @endguest
                </div>

                <div>
                    <h4>Kontak</h4>
                    <p><i class="fa-solid fa-location-dot me-2"></i>{{ config('sekolah.alamat') }}</p>
                    <p><i class="fa-solid fa-phone me-2"></i>{{ config('sekolah.telepon') }}</p>
                    <p><i class="fa-solid fa-envelope me-2"></i>{{ config('sekolah.email') }}</p>
                    <p class="mb-0"><i class="fa-regular fa-clock me-2"></i>{{ config('sekolah.jam_operasional') }}</p>
                </div>
            </div>

            <div class="cl-pub-footer-bawah">
                <span>&copy; {{ now()->year }} {{ config('sekolah.nama') }}. Seluruh hak cipta dilindungi.</span>
                <span>
                    <a href="{{ route('situs.privasi') }}">Kebijakan Privasi</a>
                    <span class="mx-2">·</span>
                    <a href="{{ route('situs.dokumen') }}">Dokumen</a>
                </span>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // tombol tema: ikon mengikuti tema aktif, pilihan disimpan di localStorage
        (function () {
            var tombol = document.getElementById('tombolTema');
            if (!tombol) return;
            var ikon = tombol.querySelector('i');
            function gambarIkon() {
                ikon.className = document.documentElement.getAttribute('data-theme') === 'dark'
                    ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            }
            gambarIkon();
            tombol.addEventListener('click', function () {
                var baru = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', baru);
                localStorage.setItem('cl-tema', baru);
                gambarIkon();
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
