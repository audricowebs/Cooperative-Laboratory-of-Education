<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" />

    {{-- tema Figma (harus setelah Bootstrap supaya bisa menimpa) --}}
    <link rel="stylesheet" href="{{ asset('css/colab-edu.css') }}" />
    @stack("styles")
    <title>@yield('title', 'CoLab-Edu') - CoLab-Edu</title>
</head>
<body class="cl-body">
    <x-navbar :title="trim($__env->yieldContent('page-title'))" />
    <div class="cl-shell">
        <x-sidebar />
        <main class="cl-main @guest @if (request()->routeIs('login')) cl-main-guest @endif @endguest">
            {{-- Session::get mengambil session dari with() di controller (hanya untuk yang sudah login) --}}
            @auth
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
            @endauth

            @yield('content')
        </main>
    </div>

    {{-- Library dulu --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Script per halaman paling akhir --}}
    @stack("scripts")
</body>
</html>
