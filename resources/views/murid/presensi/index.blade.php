@extends('layout.app')

@section('title', 'Presensi Saya')
@section('page-title', 'Presensi Saya')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('murid.tugas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <span class="cl-tag"><i class="fa-solid fa-user-check"></i>Presensi Saya</span>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Rekap Kehadiran</div>
        <h1 class="cl-heading">Presensi Saya</h1>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <p class="cl-ket mb-0" style="text-transform: none; letter-spacing: 0; font-size: 13px;">Catatan kehadiranmu pada setiap pertemuan yang dicatat guru.</p>
            <span class="cl-karya-ringkas">
                <i class="fa-solid fa-chart-simple"></i>
                <strong>{{ $persenHadir !== null ? $persenHadir . '%' : '-' }}</strong>
                tingkat kehadiran
            </span>
        </div>
    </div>

    {{-- Check-in presensi mandiri menggunakan kode sesi / QR dari guru --}}
    <form action="{{ route('murid.presensi.checkin') }}" method="POST" class="cl-form-card mb-4" novalidate>
        @csrf
        <div class="row align-items-end g-3">
            <div class="col-md-8">
                <label for="kode_sesi" class="cl-label">Check-In Presensi Mandiri <small>masukkan kode sesi dari guru di kelas</small></label>
                <input type="text" name="kode_sesi" id="kode_sesi" maxlength="16"
                    class="cl-input text-uppercase @error('kode_sesi') is-invalid @enderror"
                    value="{{ old('kode_sesi', $kodePrefill ?? '') }}"
                    placeholder="Contoh: AB12CD" style="letter-spacing: 0.14em; font-weight: 700;" required>
                @error('kode_sesi')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-md-4">
                <button type="submit" class="cl-btn cl-btn-blue cl-btn-lg w-100">
                    <i class="fa-solid fa-qrcode"></i>Check-In Sekarang
                </button>
            </div>
        </div>
    </form>

    {{-- rekap jumlah per status --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Hadir</div>
                    <span class="cl-stat-icon i-green"><i class="fa-solid fa-circle-check"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap['Hadir'] }}</div>
                <div class="cl-stat-note">pertemuan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Izin</div>
                    <span class="cl-stat-icon i-blue"><i class="fa-solid fa-envelope-open"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap['Izin'] }}</div>
                <div class="cl-stat-note">pertemuan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Sakit</div>
                    <span class="cl-stat-icon i-slate"><i class="fa-solid fa-temperature-half"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap['Sakit'] }}</div>
                <div class="cl-stat-note">pertemuan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Alfa</div>
                    <span class="cl-stat-icon i-danger"><i class="fa-solid fa-circle-xmark"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap['Alfa'] }}</div>
                <div class="cl-stat-note">pertemuan</div>
            </div>
        </div>
    </div>

    {{-- riwayat pertemuan --}}
    <div class="cl-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Topik</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $absensi)
                        @php $pertemuanItem = $absensi->pertemuan; @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div class="cl-tabel-judul">{{ $pertemuanItem->tanggal->translatedFormat('d M Y') }}</div>
                                <div class="cl-ket">{{ $pertemuanItem->tanggal->translatedFormat('l') }}</div>
                            </td>
                            <td><span class="cl-tag cl-tag-mapel">{{ $pertemuanItem->mapel->nama_mapel }}</span></td>
                            <td>{{ $pertemuanItem->guru->nama_lengkap }}</td>
                            <td>{{ $pertemuanItem->topik ?: '-' }}</td>
                            <td>
                                {{-- warna status: Hadir hijau, Izin biru, Sakit abu netral, Alfa merah --}}
                                <span class="cl-status-absen is-{{ strtolower($absensi->status) }}">
                                    @if ($absensi->status === 'Hadir')
                                        <i class="fa-solid fa-circle-check"></i>
                                    @elseif ($absensi->status === 'Izin')
                                        <i class="fa-solid fa-envelope-open"></i>
                                    @elseif ($absensi->status === 'Sakit')
                                        <i class="fa-solid fa-temperature-half"></i>
                                    @else
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    @endif
                                    {{ $absensi->status }}
                                </span>
                            </td>
                            <td>{{ $absensi->keterangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="cl-tabel-kosong">
                                    <i class="fa-solid fa-user-check"></i>
                                    Belum ada catatan kehadiran. Data akan muncul setelah guru mengisi absensi.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
