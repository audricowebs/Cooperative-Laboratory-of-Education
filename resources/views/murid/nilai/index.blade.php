@extends('layout.app')

@section('title', 'Nilai Saya')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('murid.tugas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <span class="cl-tag"><i class="fa-solid fa-star-half-stroke"></i>Nilai Saya</span>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Rekap Penilaian</div>
        <h1 class="cl-heading">Nilai Saya</h1>
        <p class="cl-ket mt-2 mb-0">Semua nilai pengumpulan tugas yang pernah kamu kirim, termasuk yang dikumpulkan kelompokmu.</p>
    </div>

    {{-- ringkasan nilai --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Sudah Dinilai</div>
                    <span class="cl-stat-icon i-green"><i class="fa-solid fa-circle-check"></i></span>
                </div>
                <div class="cl-stat-value">{{ $jumlahDinilai }}</div>
                <div class="cl-stat-note">pengumpulan dinilai guru</div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Belum Dinilai</div>
                    <span class="cl-stat-icon i-amber"><i class="fa-solid fa-hourglass-half"></i></span>
                </div>
                <div class="cl-stat-value">{{ $jumlahBelum }}</div>
                <div class="cl-stat-note">masih menunggu guru</div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Rata-rata Nilai</div>
                    <span class="cl-stat-icon i-blue"><i class="fa-solid fa-chart-simple"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rataNilai !== null ? number_format((float) $rataNilai, 2) : '-' }}</div>
                <div class="cl-stat-note">dari pengumpulan yang sudah dinilai</div>
            </div>
        </div>
    </div>

    {{-- daftar nilai per pengumpulan --}}
    <div class="cl-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>Tugas</th>
                        <th>Mata Pelajaran</th>
                        <th>Waktu Kumpul</th>
                        <th>Status</th>
                        <th class="text-center">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPengumpulan as $pengumpulan)
                        <tr>
                            <td>
                                <a href="{{ route('murid.tugas.show', $pengumpulan->tugas_id) }}" class="cl-tabel-judul cl-link-aktif">{{ $pengumpulan->tugas->judul }}</a>
                                @if ($pengumpulan->kelompok)
                                    <div class="cl-ket"><i class="fa-solid fa-people-group"></i> Kelompok {{ $pengumpulan->kelompok->nomor }}</div>
                                @endif
                                @if ($pengumpulan->catatan_guru && $pengumpulan->status_pengumpulan === 'perlu_revisi')
                                    <div class="cl-ket text-danger mt-1"><i class="fa-solid fa-rotate-left"></i> Revisi: {{ $pengumpulan->catatan_guru }}</div>
                                @elseif ($pengumpulan->komentar_guru)
                                    <div class="cl-ket mt-1"><i class="fa-regular fa-comment"></i> {{ $pengumpulan->komentar_guru }}</div>
                                @endif
                            </td>
                            <td>{{ $pengumpulan->tugas->mapel->nama_mapel }}</td>
                            <td class="text-nowrap">{{ $pengumpulan->waktu_kumpul->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                @if ($pengumpulan->status_pengumpulan === 'perlu_revisi')
                                    <span class="cl-tag" style="background: var(--cl-danger-soft); color: var(--cl-danger-text);"><i class="fa-solid fa-rotate-left"></i>Perlu Revisi</span>
                                @elseif ($pengumpulan->status == 'Terlambat' || $pengumpulan->status_pengumpulan === 'terlambat')
                                    <span class="cl-tag" style="background: var(--cl-amber-soft); color: var(--cl-amber-dark); border-color: var(--cl-amber-border);"><i class="fa-regular fa-clock"></i>Terlambat</span>
                                @else
                                    <span class="cl-tag" style="background: var(--cl-success-soft); color: var(--cl-success-text); border-color: var(--cl-success-border);"><i class="fa-solid fa-circle-check"></i>{{ $pengumpulan->labelStatusPengumpulan() }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($pengumpulan->nilai !== null)
                                    <span class="cl-nilai-besar">{{ $pengumpulan->nilai }}</span>
                                @else
                                    <span class="cl-ket">Belum dinilai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="cl-tabel-kosong">
                                    <i class="fa-regular fa-folder-open"></i>
                                    Belum ada pengumpulan. Nilai akan muncul di sini setelah kamu mengumpulkan tugas dan guru menilainya.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
