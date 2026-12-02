@extends('layout.app')

@section('title', 'Detail Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="cl-panel cl-panel-detail">
        {{-- Baris atas: Kembali, Status, Nilai --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('murid.tugas.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
            <span>
                <strong>Status:</strong>
                @if ($pengumpulanSaya && $pengumpulanSaya->status == 'Selesai')
                    <span class="cl-badge cl-badge-ok">Selesai</span>
                @elseif ($pengumpulanSaya && $pengumpulanSaya->status == 'Terlambat')
                    <span class="cl-badge cl-badge-late">Terlambat</span>
                @else
                    <span class="cl-badge cl-badge-wait">Belum dikumpulkan</span>
                @endif
            </span>
            <span><strong>Nilai:</strong> {{ $pengumpulanSaya && $pengumpulanSaya->nilai !== null ? (float) $pengumpulanSaya->nilai : '-' }}</span>
        </div>

        <h2 class="cl-h2 mb-1">{{ $tugas->judul }}</h2>
        <div class="cl-task-meta">
            <span class="cl-tag">{{ $tugas->mapel->nama_mapel }}</span>
            <span class="cl-tag">{{ $tugas->jenis }}</span>
            <small>Tenggat: {{ $tugas->tenggat->translatedFormat('l, d F Y, H:i') }} | Guru: {{ $tugas->guru->nama_lengkap }}</small>
        </div>
        <div class="cl-desc mb-3">{!! nl2br(e($tugas->deskripsi)) !!}</div>

        @if ($pengumpulanSaya)
            <div class="row g-4">
                <div class="col-md-5">
                    <div class="cl-box cl-box-link mb-4">
                        <div>Link Tugas</div>
                        @if ($pengumpulanSaya->link_tugas)
                            <a href="{{ $pengumpulanSaya->link_tugas }}" target="_blank">Menuju link</a>
                        @else
                            <div class="cl-k">-</div>
                        @endif
                        <div class="mt-2">Berkas Tugas</div>
                        @if ($pengumpulanSaya->berkas)
                            <a href="{{ $pengumpulanSaya->berkas }}" target="_blank">Buka berkas</a>
                        @else
                            <div class="cl-k">-</div>
                        @endif
                    </div>

                    <label class="cl-label">Komentar Anda</label>
                    <div class="cl-box" style="min-height: 210px;">{{ $pengumpulanSaya->catatan_siswa }}</div>
                </div>
                <div class="col-md-7">
                    <label class="cl-label">Komentar Dari Guru</label>
                    <div class="cl-box" style="min-height: 380px;">
                        @if ($pengumpulanSaya->nilai !== null)
                            {{ $pengumpulanSaya->komentar_guru }}
                        @else
                            Belum dinilai oleh guru.
                        @endif
                    </div>
                    <div class="cl-k mt-2">
                        Dikumpulkan oleh {{ $pengumpulanSaya->siswa->nama_lengkap }}, {{ $pengumpulanSaya->waktu_kumpul->translatedFormat('d F Y, H:i') }}
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-4">
                <p style="color: #777;">Tugas ini belum kamu kumpulkan.</p>
                <a href="{{ route('murid.pengumpulan.create', $tugas->id) }}" class="cl-btn cl-btn-lg">Kumpulkan Tugas</a>
            </div>
        @endif
    </div>
@endsection
