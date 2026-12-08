@extends('layout.app')

@section('title', 'Absensi Kehadiran')
@section('page-title', 'Absensi Kehadiran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="cl-h2">Absensi Kehadiran Guru</h2>
            <p class="cl-sub mb-0">Rekap kehadiran mengajarmu tiap hari kerja (Senin-Jumat). Pengisian absensi dilakukan oleh admin.</p>
        </div>
        <span class="cl-tag"><i class="fa-regular fa-calendar"></i>{{ now()->translatedFormat('l, d F Y') }}</span>
    </div>

    {{-- rekap bulan yang sedang dilihat --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Hadir</div>
                    <span class="cl-stat-icon i-green"><i class="fa-solid fa-circle-check"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap['Hadir'] }}</div>
                <div class="cl-stat-note">hari</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Terlambat</div>
                    <span class="cl-stat-icon i-amber"><i class="fa-solid fa-clock"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap['Terlambat'] }}</div>
                <div class="cl-stat-note">hari</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Izin / Sakit</div>
                    <span class="cl-stat-icon i-blue"><i class="fa-solid fa-envelope-open"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap['Izin'] + $rekap['Sakit'] }}</div>
                <div class="cl-stat-note">{{ $rekap['Izin'] }} izin · {{ $rekap['Sakit'] }} sakit</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Belum Diabsen</div>
                    <span class="cl-stat-icon {{ $belumDiisi > 0 ? 'i-danger' : 'i-slate' }}"><i class="fa-regular fa-hourglass-half"></i></span>
                </div>
                <div class="cl-stat-value">{{ $belumDiisi }}</div>
                <div class="cl-stat-note">hari kerja</div>
            </div>
        </div>
    </div>

    {{-- riwayat bulan ini --}}
    <div class="cl-panel p-0 overflow-hidden">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="padding: 16px 20px; border-bottom: 1px solid var(--cl-line);">
            <h2 class="cl-h2" style="font-size: 16px;">
                <i class="fa-solid fa-list-check me-2 cl-pintasan-iko"></i>Riwayat {{ $bulan->translatedFormat('F Y') }}
            </h2>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('guru.absensiguru.index', ['bulan' => $bulan->copy()->subMonth()->format('Y-m')]) }}"
                    class="cl-btn cl-btn-sm cl-btn-gray" title="Bulan sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
                @unless ($bulanIni)
                    <a href="{{ route('guru.absensiguru.index') }}" class="cl-btn cl-btn-sm cl-btn-gray">Bulan Ini</a>
                @endunless
                @if ($bulan->copy()->addMonth()->lte(now()->startOfMonth()))
                    <a href="{{ route('guru.absensiguru.index', ['bulan' => $bulan->copy()->addMonth()->format('Y-m')]) }}"
                        class="cl-btn cl-btn-sm cl-btn-gray" title="Bulan berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
                @endif
            </div>
        </div>
        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Diisi Pukul</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $catatan)
                        <tr>
                            <td class="text-nowrap">
                                <div class="cl-tabel-judul">{{ $catatan->tanggal->translatedFormat('d M Y') }}</div>
                                <div class="cl-ket">{{ $catatan->tanggal->translatedFormat('l') }}</div>
                            </td>
                            <td>
                                <span class="cl-status-absen is-{{ strtolower($catatan->status) }}">{{ $catatan->status }}</span>
                            </td>
                            <td>{{ $catatan->keterangan ?: '-' }}</td>
                            <td class="text-nowrap">{{ $catatan->waktu_isi ? $catatan->waktu_isi->translatedFormat('H:i') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="cl-tabel-kosong">
                                    <i class="fa-regular fa-folder-open"></i>
                                    Belum ada catatan absensi pada bulan ini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
