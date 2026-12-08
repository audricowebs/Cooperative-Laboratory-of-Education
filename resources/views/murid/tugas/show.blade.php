@extends('layout.app')

@section('title', 'Detail Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    @php
        $statusPengumpulan = $pengumpulanSaya->status_pengumpulan ?? null;
        $perluRevisi = $pengumpulanSaya && $statusPengumpulan === 'perlu_revisi';
        $selesai = $pengumpulanSaya && ($statusPengumpulan === 'selesai' || (! $statusPengumpulan && $pengumpulanSaya->status == 'Selesai'));
        $terlambat = $pengumpulanSaya && ($statusPengumpulan === 'terlambat' || (! $statusPengumpulan && $pengumpulanSaya->status == 'Terlambat'));
    @endphp

    <div class="cl-page-head">
        <a href="{{ route('murid.tugas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        @if ($perluRevisi)
            <span class="cl-badge cl-badge-late"><i class="fa-solid fa-rotate-left"></i>Perlu Revisi</span>
        @elseif ($selesai && $pengumpulanSaya->nilai !== null)
            <span class="cl-badge cl-badge-ok"><i class="fa-solid fa-circle-check"></i>Selesai</span>
        @elseif ($terlambat && $pengumpulanSaya->nilai !== null)
            <span class="cl-badge cl-badge-late"><i class="fa-solid fa-triangle-exclamation"></i>Terlambat</span>
        @elseif ($pengumpulanSaya)
            <span class="cl-badge cl-badge-wait"><i class="fa-regular fa-hourglass-half"></i>{{ $pengumpulanSaya->labelStatusPengumpulan() }}</span>
        @else
            <span class="cl-badge cl-badge-wait"><i class="fa-regular fa-clock"></i>Belum dikumpulkan</span>
        @endif
    </div>

    {{-- banner judul + info ringkas --}}
    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Detail Tugas</div>
        <h1 class="cl-heading">{{ $tugas->judul }}</h1>
        <div class="cl-task-meta mt-3 mb-0">
            <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-book-open"></i>{{ $tugas->mapel->nama_mapel }}</span>
            <span class="cl-tag {{ $tugas->jenis == 'Kelompok' ? 'cl-tag-kelompok' : 'cl-tag-individu' }}">{{ $tugas->jenis }}</span>
            <span class="cl-badge cl-badge-deadline"><i class="fa-regular fa-calendar"></i>Tenggat {{ $tugas->tenggat->translatedFormat('d M Y, H:i') }}</span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="cl-info-card">
                <span class="ic-ico"><i class="fa-solid fa-book-open"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Mata Pelajaran</div>
                    <div class="cl-v">{{ $tugas->mapel->nama_mapel }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cl-info-card">
                <span class="ic-ico i-amber"><i class="fa-regular fa-clock"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Tenggat Waktu</div>
                    <div class="cl-v">{{ $tugas->tenggat->translatedFormat('d M Y, H:i') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cl-info-card">
                <span class="ic-ico i-blue"><i class="fa-solid fa-user"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Guru Pengampu</div>
                    <div class="cl-v">{{ $tugas->guru->nama_lengkap }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cl-info-card">
                <span class="ic-ico i-green"><i class="fa-solid fa-star"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Nilai Kamu</div>
                    <div class="cl-v">{{ $pengumpulanSaya && $pengumpulanSaya->nilai !== null ? (float) $pengumpulanSaya->nilai : '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="cl-panel mb-4">
        <h2 class="cl-h2 mb-3">Deskripsi Tugas</h2>
        <div class="cl-desc">{!! nl2br(e($tugas->deskripsi)) !!}</div>
    </div>

    @if ($pengumpulanSaya)
        @if ($perluRevisi)
            <div class="cl-alert cl-alert-danger mb-4">
                <i class="fa-solid fa-rotate-left"></i>
                <div class="flex-grow-1">
                    <strong>Guru meminta revisi pada pengumpulan ini.</strong>
                    @if ($pengumpulanSaya->catatan_guru)
                        <div class="mt-1">{!! nl2br(e($pengumpulanSaya->catatan_guru)) !!}</div>
                    @endif
                    <div class="mt-2">
                        <a href="{{ route('murid.pengumpulan.edit', $pengumpulanSaya->id) }}" class="cl-btn cl-btn-sm cl-btn-blue">
                            <i class="fa-solid fa-pen"></i>Perbaiki &amp; Kirim Ulang
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-lg-5">
                <div class="cl-panel h-100">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h2 class="cl-h2 mb-0">Jawaban Kamu</h2>
                        {{-- masih bisa direvisi selama menunggu nilai atau diminta revisi guru --}}
                        @if ($pengumpulanSaya->bisaDirevisiMurid())
                            <a href="{{ route('murid.pengumpulan.edit', $pengumpulanSaya->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                                <i class="fa-solid fa-pen"></i>Revisi Pengumpulan
                            </a>
                        @endif
                    </div>

                    <div class="cl-k">Dikumpulkan Pada</div>
                    <div class="cl-v mb-3">{{ $pengumpulanSaya->waktu_kumpul->translatedFormat('d F Y, H:i') }}</div>

                    <div class="cl-k">Link Tugas</div>
                    <div class="mb-3 mt-1">
                        @if ($pengumpulanSaya->link_tugas)
                            <a href="{{ $pengumpulanSaya->link_tugas }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-gray">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka Link
                            </a>
                        @else
                            <span class="cl-sub">Tidak ada link</span>
                        @endif
                    </div>

                    <div class="cl-k">Berkas Tugas</div>
                    <div class="mb-3 mt-1">
                        @if ($pengumpulanSaya->berkas)
                            <a href="{{ $pengumpulanSaya->berkasUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-gray">
                                <i class="fa-solid fa-paperclip"></i>Buka Berkas
                            </a>
                        @else
                            <span class="cl-sub">Tidak ada berkas</span>
                        @endif
                    </div>

                    <div class="cl-k mb-1">Catatan untuk Guru</div>
                    <div class="cl-box">{{ $pengumpulanSaya->catatan_siswa ?: '-' }}</div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="cl-panel h-100">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h2 class="cl-h2 mb-0">Penilaian dari Guru</h2>
                        @if ($pengumpulanSaya->nilai !== null)
                            <span class="cl-nilai-besar"><i class="fa-solid fa-star"></i>{{ (float) $pengumpulanSaya->nilai }}</span>
                        @endif
                    </div>

                    <div class="cl-box cl-box-guru">
                        @if ($pengumpulanSaya->nilai !== null)
                            {!! nl2br(e($pengumpulanSaya->komentar_guru ?: 'Tidak ada komentar tambahan.')) !!}
                        @elseif ($perluRevisi)
                            <div class="cl-belum">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>{{ $pengumpulanSaya->catatan_guru ?: 'Pengumpulan dikembalikan guru untuk diperbaiki.' }}</span>
                            </div>
                        @else
                            <div class="cl-belum">
                                <i class="fa-regular fa-hourglass-half"></i>
                                <span>Belum dinilai oleh guru. Nilai dan komentar akan muncul di sini setelah guru memeriksa tugasmu.</span>
                            </div>
                        @endif
                    </div>
                    <div class="cl-k mt-2">Dikumpulkan oleh {{ $pengumpulanSaya->siswa->nama_lengkap }}</div>
                </div>
            </div>
        </div>

        @if ($pengumpulanSaya->riwayat->isNotEmpty())
            <div class="cl-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="cl-h2 mb-0">Riwayat Pengumpulan</h2>
                    <span class="cl-tag">{{ $pengumpulanSaya->riwayat->count() }} versi</span>
                </div>
                <div class="table-responsive">
                    <table class="cl-table cl-table-padat">
                        <thead>
                            <tr>
                                <th>Versi</th>
                                <th>Waktu Unggah</th>
                                <th>Pengunggah</th>
                                <th>Tautan / Berkas</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengumpulanSaya->riwayat as $versi)
                                <tr>
                                    <td><strong>Versi {{ $versi->versi }}</strong></td>
                                    <td class="text-nowrap">{{ $versi->waktu_unggah->translatedFormat('d M Y, H:i') }}</td>
                                    <td>{{ $versi->pengunggah->nama_lengkap ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">
                                            @if ($versi->link_tugas)
                                                <a href="{{ $versi->link_tugas }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-gray">
                                                    <i class="fa-solid fa-link"></i>Link
                                                </a>
                                            @endif
                                            @if ($versi->berkas)
                                                <a href="{{ $versi->berkasUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-gray">
                                                    <i class="fa-solid fa-paperclip"></i>Berkas
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $versi->catatan_siswa ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @else
        <div class="cl-empty">
            <i class="fa-regular fa-paper-plane cl-empty-ico"></i>
            <div class="mb-3">Tugas ini belum kamu kumpulkan.</div>
            <a href="{{ route('murid.pengumpulan.create', $tugas->id) }}" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-paper-plane"></i>Kumpulkan Tugas
            </a>
        </div>
    @endif
@endsection
