<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script>
        // tema dipasang sebelum CSS dimuat supaya halaman tidak berkedip terang
        // saat pertama dibuka dalam mode gelap (pilihan disimpan di localStorage)
        (function () {
            var tema = localStorage.getItem('cl-tema');
            if (tema !== 'dark' && tema !== 'light') {
                tema = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            document.documentElement.setAttribute('data-theme', tema);
        })();
    </script>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    {{-- tema CoLab-Edu V1 (harus setelah Bootstrap supaya bisa menimpa).
        ?v= diisi waktu terakhir file CSS diubah, jadi browser otomatis memakai versi terbaru --}}
    @php $versiCss = @filemtime(public_path('css/colab-edu.css')); @endphp
    <link rel="stylesheet" href="{{ asset('css/colab-edu.css') }}?v={{ $versiCss ?: time() }}" />
    @stack("styles")
    <title>@yield('title', 'CoLab-Edu') - CoLab-Edu</title>
</head>
<body class="cl-body {{ request()->routeIs('login') ? 'cl-halaman-login' : '' }}">
    <x-navbar :title="trim($__env->yieldContent('page-title'))" />
    <div class="cl-shell">
        <x-sidebar />
        <div class="cl-sidebar-backdrop" id="sidebarBackdrop"></div>
        <main class="cl-main @guest @if (request()->routeIs('login')) cl-main-guest @endif @endguest">
            {{-- Session::get mengambil session dari with() di controller (hanya untuk yang sudah login) --}}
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

            @yield('content')
        </main>
    </div>

    {{-- Library dulu --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Script global: drawer sidebar mobile + anti double-submit --}}
    <script>
        $(function () {
            // toggle tema gelap/terang: ikon mengikuti tema yang sedang aktif
            var $tombolTema = $('#tombolTema');
            function ikonTema() {
                return document.documentElement.getAttribute('data-theme') === 'dark'
                    ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            }
            $tombolTema.find('i').attr('class', ikonTema());
            $tombolTema.on('click', function () {
                var baru = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', baru);
                localStorage.setItem('cl-tema', baru);
                $(this).find('i').attr('class', ikonTema());
            });

            // drawer sidebar di layar kecil + backdrop yang menutup saat diklik
            var $sidebar = $('#sidebarMenu'), $backdrop = $('#sidebarBackdrop');
            if ($sidebar.length && $backdrop.length) {
                $sidebar.on('show.bs.collapse hide.bs.collapse', function (e) {
                    if (window.innerWidth >= 992) return;
                    $sidebar.toggleClass('show', e.type === 'show');
                    $backdrop.toggleClass('show', e.type === 'show');
                });
                $backdrop.on('click', function () {
                    $sidebar.collapse('hide');
                });
            }

            // anti double-submit: tombol submit dinonaktifkan sesudah browser menyusun payload form
            // supaya tombol dengan atribut name/value (mis. aksi=revisi) tetap terkirim
            $('form').on('submit', function () {
                var $form = $(this);
                if (($form.attr('method') || '').toLowerCase() === 'get' || $form.attr('onsubmit')) return;
                $form.find('button[type="submit"]').each(function () {
                    var $btn = $(this);
                    if ($btn.data('cl-loading')) return;
                    $btn.data('cl-loading', true);
                    var $old = $btn.html();
                    setTimeout(function () {
                        $btn.prop('disabled', true);
                        $btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Memproses...');
                    }, 0);
                    setTimeout(function () { $btn.prop('disabled', false).html($old).data('cl-loading', false); }, 8000);
                });
            });
        });
    </script>

    {{-- Script per halaman paling akhir --}}
    @stack("scripts")
</body>
</html>
