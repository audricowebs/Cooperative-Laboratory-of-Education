<header class="cl-topbar">
    <div class="d-flex align-items-center gap-2">
        @auth
            <button class="cl-btn-nav-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
                aria-controls="sidebarMenu" aria-expanded="false" aria-label="Buka menu">
                <i class="fa-solid fa-bars fs-5"></i>
            </button>
        @endauth
        <a href="{{ Auth::check() ? route('beranda') : route('situs.beranda') }}" class="cl-brand">
            <img src="{{ asset('images/Logo.png') }}" alt="CoLab-Edu">
            <span class="cl-brand-text">CoLab-Edu</span>
        </a>
    </div>

    @if ($title !== '')
        <div class="cl-title">{{ $title }}</div>
    @endif

    <div class="d-flex align-items-center justify-content-end gap-2 gap-sm-3">
        {{-- ganti tema gelap/terang (tersedia untuk semua, termasuk tamu) --}}
        <button type="button" id="tombolTema" class="cl-btn-tema" title="Ganti tema gelap/terang" aria-label="Ganti tema">
            <i class="fa-solid fa-moon"></i>
        </button>
        @auth
            {{-- dropdown lonceng notifikasi in-app --}}
            <div class="dropdown">
                <button type="button" class="cl-btn-tema position-relative" id="dropdownNotifikasi"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                    title="Notifikasi" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell"></i>
                    @if ($unreadCount > 0)
                        <span class="cl-notif-badge">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                    @endif
                </button>

                <div class="dropdown-menu dropdown-menu-end cl-notif-menu" aria-labelledby="dropdownNotifikasi">
                    <div class="cl-notif-head">
                        <div class="fw-bold d-flex align-items-center gap-2" style="font-size: 14px;">
                            <span>Notifikasi</span>
                            @if ($unreadCount > 0)
                                <span class="cl-tag cl-tag-mapel">{{ $unreadCount }} baru</span>
                            @endif
                        </div>
                        @if ($unreadCount > 0)
                            <form action="{{ route('notifikasi.bacaSemua') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none"
                                    style="font-size: 12px; color: var(--cl-blue);">
                                    Tandai semua sudah dibaca
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="cl-notif-list">
                        @forelse ($notifikasi as $item)
                            @php
                                $data = $item->data;
                                $belumDibaca = $item->read_at === null;
                                $ikon = $data['ikon'] ?? 'fa-bell';
                            @endphp
                            <form action="{{ route('notifikasi.baca', $item->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="cl-notif-item {{ $belumDibaca ? 'is-unread' : '' }} w-100 text-start border-0"
                                    style="font: inherit; cursor: pointer;">
                                <span class="cl-notif-ico">
                                    <i class="fa-solid {{ $ikon }}"></i>
                                </span>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <span class="{{ $belumDibaca ? 'fw-bold' : 'fw-semibold' }}" style="font-size: 13px; color: var(--cl-text);">
                                            {{ $data['judul'] ?? 'Notifikasi' }}
                                        </span>
                                        @if ($belumDibaca)
                                            <span class="cl-notif-dot"></span>
                                        @endif
                                    </div>
                                    @if (! empty($data['pesan']))
                                        <div class="cl-desc mt-1" style="font-size: 12px;">{{ $data['pesan'] }}</div>
                                    @endif
                                    <div class="cl-ket mt-1">
                                        {{ $item->created_at?->diffForHumans() }}
                                    </div>
                                </div>
                                </button>
                            </form>
                        @empty
                            <div class="cl-notif-empty">
                                <i class="fa-regular fa-bell-slash d-block fs-4 mb-2"></i>
                                Belum ada notifikasi.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- galeri sudah ada di menu sidebar, jadi navbar tidak perlu link galeri lagi --}}
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="cl-btn cl-btn-top cl-btn-compact-mobile">
                    <i class="fa-solid fa-right-from-bracket d-sm-none"></i><span class="d-none d-sm-inline">Logout</span>
                </button>
            </form>
            @if (Auth::user()->role == 'murid')
                {{-- chip murid: klik menuju halaman kelola akun sendiri --}}
                <a href="{{ route('akun.saya') }}" title="Kelola Akun"
                    class="text-decoration-none d-inline-flex align-items-center gap-2">
                    @if (Auth::user()->foto_profil)
                        <img src="{{ Auth::user()->foto_profil }}" alt="Foto {{ Auth::user()->nama_lengkap }}" class="cl-avatar-foto">
                    @else
                        <span class="cl-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</span>
                    @endif
                    <span class="cl-tag d-none d-sm-inline-flex">Murid</span>
                </a>
            @elseif (Auth::user()->role == 'admin')
                {{-- klik chip menuju halaman kelola akun sendiri --}}
                <a href="{{ route('akun.saya') }}" title="Kelola Akun" class="text-decoration-none d-inline-flex align-items-center gap-2">
                    @if (Auth::user()->foto_profil)
                        <img src="{{ Auth::user()->foto_profil }}" alt="Foto {{ Auth::user()->nama_lengkap }}" class="cl-avatar-foto">
                    @else
                        <span class="cl-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</span>
                    @endif
                    <span class="cl-tag cl-tag-admin d-none d-sm-inline-flex">Admin</span>
                </a>
            @else
                <a href="{{ route('akun.saya') }}" title="Kelola Akun" class="text-decoration-none d-inline-flex align-items-center gap-2">
                    @if (Auth::user()->foto_profil)
                        <img src="{{ Auth::user()->foto_profil }}" alt="Foto {{ Auth::user()->nama_lengkap }}" class="cl-avatar-foto">
                    @else
                        <span class="cl-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</span>
                    @endif
                    <span class="cl-tag d-none d-sm-inline-flex">Guru</span>
                </a>
            @endif
        @else
            <a href="{{ route('situs.berita') }}" class="cl-btn cl-btn-gray cl-btn-md d-none d-md-inline-flex">Berita</a>
            <a href="{{ route('karya.publik') }}" class="cl-btn cl-btn-gray cl-btn-md d-none d-sm-inline-flex">Galeri Karya</a>
            <a href="{{ route('login') }}" class="cl-btn cl-btn-md">Masuk</a>
        @endauth
    </div>
</header>
