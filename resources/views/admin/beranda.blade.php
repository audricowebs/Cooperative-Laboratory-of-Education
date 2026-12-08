@extends('layout.app')

@section('title', 'Beranda')
@section('page-title', 'Panel Admin')

@section('content')
    {{-- sapaan pembuka --}}
    <div class="cl-hero mb-4">
        <div>
            <div class="cl-k mb-1">Panel Admin</div>
            <h1 class="cl-heading mb-1">Halo, {{ \Illuminate\Support\Str::before($user->nama_lengkap, ' ') }} 👋</h1>
            <p class="mb-0" style="color: var(--cl-text-secondary); font-size: 13.5px;">
                Kelola akun guru &amp; murid, mata pelajaran, kelas, dan jadwal dari satu tempat.
            </p>
        </div>
        <div class="text-end">
            <span class="cl-tag cl-hero-date">
                <i class="fa-regular fa-calendar"></i>{{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Guru</div>
                    <span class="cl-stat-icon i-blue"><i class="fa-solid fa-chalkboard-user"></i></span>
                </div>
                <div class="cl-stat-value">{{ $jumlahGuru }}</div>
                <div class="cl-stat-note">akun guru terdaftar</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Murid</div>
                    <span class="cl-stat-icon i-green"><i class="fa-solid fa-user-graduate"></i></span>
                </div>
                <div class="cl-stat-value">{{ $jumlahMurid }}</div>
                <div class="cl-stat-note">akun murid terdaftar</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Kelas</div>
                    <span class="cl-stat-icon i-amber"><i class="fa-solid fa-school"></i></span>
                </div>
                <div class="cl-stat-value">{{ $jumlahKelas }}</div>
                <div class="cl-stat-note">kelas aktif</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Mata Pelajaran</div>
                    <span class="cl-stat-icon"><i class="fa-solid fa-book-open"></i></span>
                </div>
                <div class="cl-stat-value">{{ $jumlahMapel }}</div>
                <div class="cl-stat-note">mapel tersedia</div>
            </div>
        </div>
    </div>

    {{-- pintasan menuju halaman kelola --}}
    <h2 class="cl-h2 mb-3">Pintasan</h2>
    <div class="cl-grid">
        <a href="{{ route('admin.akun.index') }}" class="cl-task">
            <div class="cl-task-top">
                <h3 class="cl-h-card"><i class="fa-solid fa-users-gear me-2 cl-pintasan-iko"></i>Kelola Akun</h3>
            </div>
            <div class="cl-desc">
                <div class="cl-clamp">Tambah, perbaiki, atau hapus akun guru dan murid, termasuk mengganti passwordnya.</div>
            </div>
            <div class="cl-card-footer">
                <span class="cl-btn cl-btn-sm cl-btn-blue ms-auto">Buka<i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </a>
        <a href="{{ route('admin.mapel.index') }}" class="cl-task">
            <div class="cl-task-top">
                <h3 class="cl-h-card"><i class="fa-solid fa-book me-2 cl-pintasan-iko i-amber"></i>Mata Pelajaran</h3>
            </div>
            <div class="cl-desc">
                <div class="cl-clamp">Atur daftar mata pelajaran yang diampu guru dan tampil di jadwal.</div>
            </div>
            <div class="cl-card-footer">
                <span class="cl-btn cl-btn-sm cl-btn-blue ms-auto">Buka<i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </a>
        <a href="{{ route('admin.kelas.index') }}" class="cl-task">
            <div class="cl-task-top">
                <h3 class="cl-h-card"><i class="fa-solid fa-school me-2 cl-pintasan-iko i-blue"></i>Kelas</h3>
            </div>
            <div class="cl-desc">
                <div class="cl-clamp">Kelola daftar kelas beserta murid yang ada di dalamnya.</div>
            </div>
            <div class="cl-card-footer">
                <span class="cl-btn cl-btn-sm cl-btn-blue ms-auto">Buka<i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </a>
        <a href="{{ route('admin.jadwal.index') }}" class="cl-task">
            <div class="cl-task-top">
                <h3 class="cl-h-card"><i class="fa-solid fa-calendar-days me-2 cl-pintasan-iko i-green"></i>Jadwal Pelajaran</h3>
            </div>
            <div class="cl-desc">
                <div class="cl-clamp">Atur jadwal pelajaran per kelas yang tampil di beranda murid dan guru.</div>
            </div>
            <div class="cl-card-footer">
                <span class="cl-btn cl-btn-sm cl-btn-blue ms-auto">Buka<i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </a>
    </div>
@endsection
