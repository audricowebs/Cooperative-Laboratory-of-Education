@extends('layout.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('content')
    <div class="mb-4">
        <h1 class="cl-heading">Selamat Datang, {{ \Illuminate\Support\Str::before($user->nama_lengkap, ' ') }}</h1>
        <p class="cl-sub">Ringkasan tugas dan jadwal pelajaran kelas {{ $user->kelas->nama_kelas ?? '-' }}.</p>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <span class="cl-stat-icon"><i class="fa-solid fa-hourglass-half"></i></span>
                <div class="cl-stat-label">Tugas Pending</div>
                <div class="cl-stat-value">{{ $tugasPending }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <span class="cl-stat-icon"><i class="fa-solid fa-circle-check"></i></span>
                <div class="cl-stat-label">Tugas Selesai</div>
                <div class="cl-stat-value">{{ $tugasSelesai }}</div>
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
                <span class="cl-stat-icon"><i class="fa-solid fa-star"></i></span>
                <div class="cl-stat-label">Rating Anda</div>
                <div class="cl-stat-value">{{ $rating !== null ? number_format((float) $rating, 1) : '-' }}</div>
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
