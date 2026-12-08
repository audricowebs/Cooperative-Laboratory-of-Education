@extends('layout.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('content')
    {{-- sapaan pembuka --}}
    <div class="cl-hero mb-4">
        <div>
            <div class="cl-k mb-1">Portal Siswa</div>
            <h1 class="cl-heading mb-1">Halo, {{ \Illuminate\Support\Str::before($user->nama_lengkap, ' ') }} 👋</h1>
            <p class="mb-0" style="color: var(--cl-text-secondary); font-size: 13.5px;">
                Kamu punya <strong>{{ $tugasPending }} tugas</strong> yang belum dikumpulkan. Semangat ya!
            </p>
        </div>
        <div class="text-end">
            <span class="cl-tag cl-hero-date">
                <i class="fa-regular fa-calendar"></i>{{ now()->translatedFormat('l, d F Y') }}
            </span>
            <div class="small mt-2" style="color: var(--cl-muted);">
                Kelas <strong>{{ $user->kelas->nama_kelas ?? '-' }}</strong> · Rayon {{ $user->rayon ?? '-' }}
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Tugas Pending</div>
                    <span class="cl-stat-icon"><i class="fa-solid fa-hourglass-half"></i></span>
                </div>
                <div class="cl-stat-value">{{ $tugasPending }}</div>
                <div class="cl-stat-note">belum dikumpulkan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Tugas Selesai</div>
                    <span class="cl-stat-icon i-green"><i class="fa-solid fa-circle-check"></i></span>
                </div>
                <div class="cl-stat-value">{{ $tugasSelesai }}</div>
                <div class="cl-stat-note">sudah dikumpulkan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Kelompok Belajar</div>
                    <span class="cl-stat-icon i-blue"><i class="fa-solid fa-people-group"></i></span>
                </div>
                <div class="cl-stat-value">{{ $kelompok }}</div>
                <div class="cl-stat-note">kelompok diikuti</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Poin Saya</div>
                    <span class="cl-stat-icon i-amber"><i class="fa-solid fa-medal"></i></span>
                </div>
                <div class="cl-stat-value">{{ number_format($poin) }}</div>
                <div class="cl-stat-note">
                    @if ($user->kelas_id)
                        Peringkat {{ $peringkatKelas['peringkat'] }} dari {{ $peringkatKelas['total'] }} di kelas
                    @else
                        peringkat per kelas
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- pengumuman dari admin --}}
    @include('pengumuman._daftar')

    {{-- tugas terdekat: belum dikumpulkan dan tenggatnya paling dekat --}}
    <div class="cl-panel mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="cl-h2 mb-0"><i class="fa-solid fa-hourglass-half me-2 cl-pintasan-iko"></i>Tugas Terdekat</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('murid.kalender') }}" class="cl-btn cl-btn-sm cl-btn-gray"><i class="fa-solid fa-calendar-week"></i>Kalender</a>
                <a href="{{ route('murid.tugas.index') }}" class="cl-btn cl-btn-sm cl-btn-gray">Lihat Semua</a>
            </div>
        </div>
        @forelse ($tugasTerdekat as $tugasDekat)
            <div class="cl-baris-orang">
                <span class="cl-stat-icon" style="width: 34px; height: 34px; font-size: 12px;"><i class="fa-solid fa-clipboard-list"></i></span>
                <div class="flex-grow-1" style="min-width: 0;">
                    <a href="{{ route('murid.pengumpulan.create', $tugasDekat->id) }}" class="cl-orang-nama cl-link-aktif">{{ $tugasDekat->judul }}</a>
                    <div class="cl-ket">{{ $tugasDekat->mapel->nama_mapel }} · Tenggat {{ $tugasDekat->tenggat->translatedFormat('d M, H:i') }}</div>
                </div>
                <span class="cl-badge cl-badge-wait">{{ $tugasDekat->tenggat->diffForHumans() }}</span>
            </div>
        @empty
            <div class="cl-belum">
                <i class="fa-regular fa-thumbs-up"></i>
                <span>Tidak ada tugas yang mendekati tenggat. Mantap!</span>
            </div>
        @endforelse
    </div>

    {{-- Jadwal: baris = urutan pelajaran, kolom = hari. Sabtu dan Minggu satu kolom penuh. --}}
    @php
        $hariKerja = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    @endphp
    <div class="cl-panel p-0 overflow-hidden">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="padding: 16px 20px; border-bottom: 1px solid var(--cl-line);">
            <h2 class="cl-h2" style="font-size: 16px;">Jadwal Pelajaran Mingguan</h2>
            <div class="d-flex gap-3 small" style="color: var(--cl-muted); font-size: 11.5px;">
                <span><i class="fa-solid fa-square me-1" style="color: var(--cl-primary); font-size: 9px;"></i>Hari Kerja</span>
                <span><i class="fa-solid fa-square me-1" style="color: var(--cl-blue); font-size: 9px;"></i>Akhir Pekan</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="cl-timetable">
                <thead>
                    <tr>
                        @foreach ($hariKerja as $hari)
                            <th>{{ $hari }}</th>
                        @endforeach
                        <th class="cl-weekend">Sabtu</th>
                        <th class="cl-weekend">Minggu</th>
                    </tr>
                </thead>
                <tbody>
                    @for ($baris = 0; $baris < $jumlahBaris; $baris++)
                        <tr>
                            @foreach ($hariKerja as $hari)
                                @php $item = $jadwal->get($hari, collect())->values()->get($baris); @endphp
                                <td>
                                    @if ($item)
                                        <div class="cl-slot">
                                            <span class="cl-slot-mapel">{{ $item->mapel->nama_mapel }}</span>
                                            <span class="cl-slot-jam"><i class="fa-regular fa-clock me-1"></i>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</span>
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                            @if ($baris == 0)
                                @foreach (['Sabtu', 'Minggu'] as $hari)
                                    <td rowspan="{{ $jumlahBaris }}" class="cl-weekend">
                                        @foreach ($jadwal->get($hari, collect()) as $item)
                                            <div class="cl-slot" style="border-left-color: var(--cl-blue);">
                                                <span class="cl-slot-mapel">{{ $item->mapel->nama_mapel }}</span>
                                                <span class="cl-slot-jam"><i class="fa-regular fa-clock me-1"></i>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</span>
                                            </div>
                                        @endforeach
                                    </td>
                                @endforeach
                            @endif
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
@endsection
