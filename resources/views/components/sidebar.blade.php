@auth
    @php
        $role = Auth::user()->role;
        // persetujuan karya hanya untuk wali kelas (guru); angka = karya yang masih menunggu
        $bolehMenyetujui = $role == 'guru' && Auth::user()->kelasDiwalikan()->exists();
        $jumlahMenunggu = $bolehMenyetujui ? App\Models\Karya::menungguUntuk(Auth::user())->count() : 0;
    @endphp
    <aside class="cl-sidebar collapse d-lg-block" id="sidebarMenu">
        <div class="cl-sidebar-inner">
            {{-- label ruang kerja sesuai role --}}
            <div class="cl-menu-label">
                <i class="fa-solid fa-bars me-1"></i>
                {{ $role == 'admin' ? 'PANEL ADMIN' : ($role == 'guru' ? 'RUANG KERJA GURU' : 'PORTAL SISWA') }}
            </div>

            <nav class="cl-nav">
                {{-- Menu yang tidak berhak diakses tidak ditampilkan --}}
                <a href="{{ route('beranda') }}" class="cl-nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Beranda</span>
                </a>

                @if ($role == 'admin')
                    {{-- menu khusus admin --}}
                    <a href="{{ route('admin.akun.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.akun*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-gear"></i>
                        <span>Akun Pengguna</span>
                    </a>
                    <a href="{{ route('admin.mapel.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.mapel*') ? 'active' : '' }}">
                        <i class="fa-solid fa-book"></i>
                        <span>Mata Pelajaran</span>
                    </a>
                    <a href="{{ route('admin.kelas.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.kelas*') ? 'active' : '' }}">
                        <i class="fa-solid fa-school"></i>
                        <span>Kelas</span>
                    </a>
                    <a href="{{ route('admin.jadwal.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.jadwal*') ? 'active' : '' }}">
                        <i class="fa-solid fa-calendar-days"></i>
                        <span>Jadwal Pelajaran</span>
                    </a>
                    <a href="{{ route('admin.tahun-ajaran.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.tahun-ajaran*') ? 'active' : '' }}">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Tahun Ajaran</span>
                    </a>
                    <a href="{{ route('admin.pengumuman.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.pengumuman*') ? 'active' : '' }}">
                        <i class="fa-solid fa-bullhorn"></i>
                        <span>Pengumuman</span>
                    </a>
                    <a href="{{ route('admin.berita.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.berita*') ? 'active' : '' }}">
                        <i class="fa-solid fa-newspaper"></i>
                        <span>Berita &amp; Agenda</span>
                    </a>
                    <a href="{{ route('admin.dokumen.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.dokumen*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-arrow-down"></i>
                        <span>Dokumen Unduhan</span>
                    </a>
                @else
                <a href="{{ route($role . '.tugas.index') }}"
                    class="cl-nav-link {{ request()->routeIs('*.tugas.*', '*.pengumpulan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Tugas-Tugas</span>
                </a>
                @if ($role == 'murid')
                    {{-- menu tambahan khusus murid --}}
                    <a href="{{ route('murid.nilai.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.nilai.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-star-half-stroke"></i>
                        <span>Nilai Saya</span>
                    </a>
                    <a href="{{ route('murid.kalender') }}"
                        class="cl-nav-link {{ request()->routeIs('*.kalender*') ? 'active' : '' }}">
                        <i class="fa-solid fa-calendar-week"></i>
                        <span>Kalender Tenggat</span>
                    </a>
                    <a href="{{ route('murid.materi.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.materi.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-folder-open"></i>
                        <span>Bank Materi</span>
                    </a>
                    <a href="{{ route('murid.poin.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.poin.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-medal"></i>
                        <span>Poin Saya</span>
                    </a>
                    <a href="{{ route('siswa.publik', Auth::user()->username) }}"
                        class="cl-nav-link {{ request()->routeIs('siswa.publik') ? 'active' : '' }}">
                        <i class="fa-solid fa-id-badge"></i>
                        <span>Portofolio Publik</span>
                    </a>
                @endif
                    <a href="{{ route($role . '.kelompok.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.kelompok.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-people-group"></i>
                        <span>Kelompok Belajar</span>
                    </a>
                    <a href="{{ route($role . '.karya.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.karya.*', 'karya.publik*') ? 'active' : '' }}">
                        <i class="fa-solid fa-images"></i>
                        <span>Galeri Karya</span>
                    </a>
                    @if ($role == 'guru')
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
                        <a href="{{ route('guru.materi.index') }}"
                            class="cl-nav-link {{ request()->routeIs('*.materi.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Bank Materi</span>
                        </a>
                        {{-- hanya muncul kalau guru ini walikan kelas; angka = karya yang masih menunggu --}}
                        @if ($bolehMenyetujui)
                            <a href="{{ route('persetujuan.index') }}"
                                class="cl-nav-link {{ request()->routeIs('persetujuan*') ? 'active' : '' }}">
                                <i class="fa-solid fa-stamp"></i>
                                <span>Persetujuan Karya</span>
                                @if ($jumlahMenunggu > 0)
                                    <span class="cl-nav-badge">{{ $jumlahMenunggu }}</span>
                                @endif
                            </a>
                        @endif
                    @else
                        <a href="{{ route('murid.laporan.create') }}"
                            class="cl-nav-link {{ request()->routeIs('*.laporan.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Laporan Pribadi</span>
                        </a>
                    @endif
                @endif

                {{-- grup Kehadiran: menu kehadiran murid & guru dikelompokkan di sini --}}
                <div class="cl-menu-label">Kehadiran</div>
                @if ($role == 'admin')
                    <a href="{{ route('admin.absensiguru.index') }}"
                        class="cl-nav-link {{ request()->routeIs('admin.absensiguru*') ? 'active' : '' }}">
                        <i class="fa-solid fa-id-card"></i>
                        <span>Rekap Kehadiran Guru</span>
                    </a>
                @elseif ($role == 'murid')
                    <a href="{{ route('murid.presensi.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.presensi.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-check"></i>
                        <span>Presensi Saya</span>
                    </a>
                @else
                    <a href="{{ route('guru.presensi.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.presensi.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-check"></i>
                        <span>Presensi Murid</span>
                    </a>
                    <a href="{{ route('guru.absensiguru.index') }}"
                        class="cl-nav-link {{ request()->routeIs('*.absensiguru.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-id-card"></i>
                        <span>Absensi Saya</span>
                    </a>
                @endif
            </nav>

            {{-- kartu profil user --}}
            <div class="cl-sidebar-footer">
                <div class="d-flex align-items-center gap-2">
                    @if (Auth::user()->foto_profil)
                        <img src="{{ Auth::user()->foto_profil }}" alt="{{ Auth::user()->nama_lengkap }}" class="cl-avatar-foto">
                    @else
                        <span class="cl-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</span>
                    @endif
                    <div>
                        Selamat Datang
                        @if ($role == 'murid')
                            {{-- nama murid bisa diklik menuju halaman profil siswa --}}
                            <a href="{{ route('siswa.publik', Auth::user()->username) }}"><strong>{{ Auth::user()->nama_lengkap }}</strong></a>
                            <div class="small" style="color: var(--cl-muted);">{{ Auth::user()->kelas->nama_kelas ?? '-' }}</div>
                        @elseif ($role == 'admin')
                            <strong>{{ Auth::user()->nama_lengkap }}</strong>
                            <div class="small" style="color: var(--cl-muted);">Panel Admin</div>
                        @else
                            <strong>{{ Auth::user()->nama_lengkap }}</strong>
                            <div class="small" style="color: var(--cl-muted);">{{ Auth::user()->mapelList->pluck('nama_mapel')->implode(', ') ?: '-' }}</div>
                        @endif

                        {{-- semua role bisa mengelola profil & passwordnya sendiri --}}
                        <a href="{{ route('akun.saya') }}" class="small d-inline-block mt-1" style="color: var(--cl-blue); text-decoration: none;">
                            <i class="fa-solid fa-user-gear me-1"></i>Kelola Akun
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </aside>
@endauth
