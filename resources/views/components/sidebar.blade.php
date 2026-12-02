@auth
    <aside class="cl-sidebar collapse d-lg-block" id="sidebarMenu">
        <div class="cl-sidebar-inner">
            <div class="cl-menu-label"><i class="fa-solid fa-bars me-1"></i> MENU</div>

            <nav class="cl-nav">
                {{-- Menu yang tidak berhak diakses tidak ditampilkan (guru: ada Penilaian, murid: tidak) --}}
                <a href="{{ route('beranda') }}" class="cl-nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route(Auth::user()->role . '.tugas.index') }}"
                    class="cl-nav-link {{ request()->routeIs('*.tugas.*', '*.pengumpulan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Tugas-Tugas</span>
                </a>
                <a href="{{ route(Auth::user()->role . '.kelompok.index') }}"
                    class="cl-nav-link {{ request()->routeIs('*.kelompok.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-people-group"></i>
                    <span>Kelompok Belajar</span>
                </a>
                <a href="{{ route(Auth::user()->role . '.karya.index') }}"
                    class="cl-nav-link {{ request()->routeIs('*.karya.*', 'karya.publik*') ? 'active' : '' }}">
                    <i class="fa-solid fa-images"></i>
                    <span>Galeri Karya</span>
                </a>
                @if (Auth::user()->role == 'guru')
                    <a href="{{ route('guru.laporan.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.laporan.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Laporan Pribadi</span>
                    </a>
                    <a href="{{ route('guru.penilaian.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.penilaian.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clipboard-check"></i>
                        <span>Penilaian</span>
                    </a>
                @else
                    <a href="{{ route('murid.laporan.create') }}"
                        class="cl-nav-link {{ request()->routeIs('*.laporan.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Laporan Pribadi</span>
                    </a>
                @endif
            </nav>

            <div class="cl-sidebar-footer">
                Selamat Datang
                @if (Auth::user()->role == 'murid')
                    {{-- nama murid bisa diklik menuju halaman profil siswa --}}
                    <a href="{{ route('profil.show', Auth::id()) }}" class="text-decoration-none">
                        <strong>{{ Auth::user()->nama_lengkap }}</strong>
                    </a>
                @else
                    <strong>{{ Auth::user()->nama_lengkap }}</strong>
                @endif
            </div>
        </div>
    </aside>
@endauth
