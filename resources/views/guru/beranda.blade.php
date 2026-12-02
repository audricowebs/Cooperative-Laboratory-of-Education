@extends('layout.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('content')
    <div class="mb-4">
        <h1 class="cl-heading">Selamat Datang, {{ \Illuminate\Support\Str::before($user->nama_lengkap, ' ') }}</h1>
        <p class="cl-sub">Ringkasan tugas dan jadwal mengajar {{ $user->mapel->nama_mapel ?? '' }}.</p>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <span class="cl-stat-icon"><i class="fa-solid fa-book-open"></i></span>
                <div class="cl-stat-label">Tugas Dibuat</div>
                <div class="cl-stat-value">{{ $tugasDibuat }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <span class="cl-stat-icon"><i class="fa-solid fa-clipboard-check"></i></span>
                <div class="cl-stat-label">Tugas Dinilai</div>
                <div class="cl-stat-value">{{ $tugasDinilai }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <span class="cl-stat-icon"><i class="fa-solid fa-people-group"></i></span>
                <div class="cl-stat-label">Kelompok Belajar</div>
                <div class="cl-stat-value">{{ $kelompok }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <span class="cl-stat-icon"><i class="fa-solid fa-user-check"></i></span>
                <div class="cl-stat-label">Persenan Kehadiran Guru</div>
                <div class="cl-stat-value">-</div>
                <div class="cl-stat-note">Belum tersedia</div>
            </div>
        </div>
    </div>

    {{-- Jadwal: baris = urutan pelajaran, kolom = hari. Sabtu dan Minggu satu kolom penuh. --}}
    @php
        $hariKerja = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    @endphp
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
                                    <strong>{{ $item->mapel->nama_mapel }}</strong>
                                    <span>{{ $item->kelas->nama_kelas }}</span>
                                    <span>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</span>
                                </div>
                                @endif
                            </td>
                        @endforeach
                        @if ($baris == 0)
                            @foreach (['Sabtu', 'Minggu'] as $hari)
                                <td rowspan="{{ $jumlahBaris }}" class="cl-weekend">
                                    @foreach ($jadwal->get($hari, collect()) as $item)
                                        <div class="cl-slot mb-2">
                                    <strong>{{ $item->mapel->nama_mapel }}</strong>
                                    <span>{{ $item->kelas->nama_kelas }}</span>
                                    <span>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</span>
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
@endsection
