@extends('layout.app')

@section('title', 'Kalender Tenggat')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('murid.tugas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <span class="cl-tag"><i class="fa-solid fa-calendar-week"></i>Kalender Tenggat</span>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Peta Tenggat Tugas</div>
        <h1 class="cl-heading">{{ $bulan->translatedFormat('F Y') }}</h1>
        <p class="cl-ket mt-2 mb-0">Tanggal yang berwarna kuning berisi tenggat tugas. Yang ditandai merah adalah hari ini.</p>
    </div>

    {{-- kalender bulanan: navigasi bulan sebelumnya / berikutnya di kepala panel --}}
    <div class="cl-panel p-0 overflow-hidden mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="padding: 12px 20px; border-bottom: 1px solid var(--cl-line);">
            <a href="{{ route('murid.kalender', ['bulan' => $bulanSebelumnya->format('Y-m')]) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                <i class="fa-solid fa-chevron-left"></i>{{ $bulanSebelumnya->translatedFormat('F') }}
            </a>
            <a href="{{ route('murid.kalender') }}" class="cl-btn cl-btn-sm cl-btn-gray">
                <i class="fa-solid fa-calendar-day"></i>Bulan Ini
            </a>
            <a href="{{ route('murid.kalender', ['bulan' => $bulanBerikutnya->format('Y-m')]) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                {{ $bulanBerikutnya->translatedFormat('F') }}<i class="fa-solid fa-chevron-right"></i>
            </a>
        </div>

        <div class="cl-kalender">
            <div class="cl-kalender-head">
                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $namaHari)
                    <span>{{ $namaHari }}</span>
                @endforeach
            </div>
            <div class="cl-kalender-grid">
                @foreach ($sel as $tanggal)
                    @php
                        $kunciTanggal = $tanggal->format('Y-m-d');
                        $tugasHari = $tugasPerTanggal->get($kunciTanggal);
                        $diLuarBulan = ! $tanggal->isSameMonth($bulan);
                    @endphp
                    <div class="cl-sel {{ $diLuarBulan ? 'is-luar' : '' }} {{ $kunciTanggal === $hariIni ? 'is-hari-ini' : '' }} {{ $tugasHari ? 'is-punya' : '' }}">
                        <span class="cl-sel-tanggal">{{ $tanggal->day }}</span>
                        @if ($tugasHari)
                            <div class="cl-sel-tugas">
                                @foreach ($tugasHari->take(2) as $tugasHari)
                                    <span class="cl-sel-dot" title="{{ $tugasHari->judul }}">{{ $tugasHari->judul }}</span>
                                @endforeach
                                @if ($tugasHari->count() > 2)
                                    <span class="cl-sel-lagi">+{{ $tugasHari->count() - 2 }} lagi</span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- daftar semua tenggat pada bulan ini --}}
    <div class="cl-panel">
        <h2 class="cl-h2 mb-3">Tenggat Bulan {{ $bulan->translatedFormat('F') }} ({{ $tugasBulan->count() }})</h2>
        @forelse ($tugasBulan as $tugasItem)
            <div class="cl-baris-orang mb-2">
                <span class="cl-stat-icon" style="width: 34px; height: 34px; font-size: 12px;"><i class="fa-regular fa-calendar"></i></span>
                <div class="flex-grow-1" style="min-width: 0;">
                    <a href="{{ route('murid.tugas.show', $tugasItem->id) }}" class="cl-orang-nama cl-link-aktif">{{ $tugasItem->judul }}</a>
                    <div class="cl-ket">{{ $tugasItem->mapel->nama_mapel }} · Tenggat {{ $tugasItem->tenggat->translatedFormat('d M Y, H:i') }}</div>
                </div>
                <span class="cl-badge cl-badge-deadline"><i class="fa-regular fa-calendar"></i>{{ $tugasItem->tenggat->diffForHumans() }}</span>
            </div>
        @empty
            <div class="cl-belum">
                <i class="fa-regular fa-calendar"></i>
                <span>Tidak ada tenggat tugas di bulan ini.</span>
            </div>
        @endforelse
    </div>
@endsection
