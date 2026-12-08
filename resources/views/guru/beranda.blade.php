@extends('layout.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('content')
    {{-- sapaan pembuka --}}
    <div class="cl-hero mb-4">
        <div>
            <div class="cl-k mb-1">Ruang Kerja Guru</div>
            <h1 class="cl-heading mb-1">Halo, {{ \Illuminate\Support\Str::before($user->nama_lengkap, ' ') }} 👋</h1>
            <p class="mb-0" style="color: var(--cl-text-secondary); font-size: 13.5px;">
                <strong>{{ $tugasDinilai }}</strong> pengumpulan sudah dinilai dari <strong>{{ $tugasDibuat }}</strong> tugas yang kamu buat.
            </p>
        </div>
        <div class="text-end">
            <span class="cl-tag cl-hero-date">
                <i class="fa-regular fa-calendar"></i>{{ now()->translatedFormat('l, d F Y') }}
            </span>
            <div class="small mt-2" style="color: var(--cl-muted);">
                Guru <strong>{{ $user->mapelList->pluck('nama_mapel')->implode(', ') ?: '-' }}</strong>
            </div>
        </div>
    </div>

    {{-- pengumuman dari admin --}}
    @include('pengumuman._daftar')

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Tugas Dibuat</div>
                    <span class="cl-stat-icon"><i class="fa-solid fa-book-open"></i></span>
                </div>
                <div class="cl-stat-value">{{ $tugasDibuat }}</div>
                <div class="cl-stat-note">tugas yang kamu buat</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Tugas Dinilai</div>
                    <span class="cl-stat-icon i-green"><i class="fa-solid fa-clipboard-check"></i></span>
                </div>
                <div class="cl-stat-value">{{ $tugasDinilai }}</div>
                <div class="cl-stat-note">pengumpulan dinilai</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Kelompok Belajar</div>
                    <span class="cl-stat-icon i-blue"><i class="fa-solid fa-people-group"></i></span>
                </div>
                <div class="cl-stat-value">{{ $kelompok }}</div>
                <div class="cl-stat-note">kelompok dibentuk</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Persentase Kehadiran</div>
                    <span class="cl-stat-icon i-amber"><i class="fa-solid fa-user-check"></i></span>
                </div>
                <div class="cl-stat-value">-</div>
                <div class="cl-stat-note">Belum tersedia</div>
            </div>
        </div>
    </div>

    {{-- Jadwal: baris = urutan pelajaran, kolom = hari. Sabtu dan Minggu satu kolom penuh. --}}
    @php
        $hariKerja = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    @endphp
    <div class="cl-panel p-0 overflow-hidden">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="padding: 16px 20px; border-bottom: 1px solid var(--cl-line);">
            <h2 class="cl-h2" style="font-size: 16px;">Jadwal Mengajar Mingguan</h2>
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
                                            <span class="cl-tag" style="padding: 2px 8px; font-size: 10px;">{{ $item->kelas->nama_kelas }}</span>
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
                                            <span class="cl-tag" style="padding: 2px 8px; font-size: 10px;">{{ $item->kelas->nama_kelas }}</span>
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
