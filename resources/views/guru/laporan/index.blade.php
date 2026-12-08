@extends('layout.app')

@section('title', 'Laporan Pribadi')
@section('page-title', 'Laporan Pribadi')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Laporan Pribadi</h2>
            <p class="cl-sub mb-0">
                {{ $daftarLaporan->count() ? 'Ada ' . $daftarLaporan->count() . ' laporan yang ditujukan kepadamu.' : 'Belum ada laporan yang ditujukan kepadamu.' }}
                Laporan harus ditindaklanjuti, sekecil apa pun.
            </p>
        </div>
    </div>

    <div class="row g-3">
        {{-- kiri: daftar laporan yang ditujukan ke guru ini (privat) --}}
        <div class="col-lg-7">
            <div class="d-flex flex-column gap-3">
                @forelse ($daftarLaporan as $laporan)
                    <a href="{{ route('guru.laporan.show', $laporan->id) }}" class="cl-task cl-laporan-kartu">
                        <div class="cl-task-top">
                            <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-flag"></i>{{ $laporan->jenis_masalah }}</span>
                            <span class="cl-byline"><i class="fa-regular fa-clock"></i>{{ $laporan->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <div class="cl-desc">
                            <div class="cl-clamp">{{ $laporan->deskripsi }}</div>
                        </div>
                        <div class="cl-card-footer">
                            <span class="cl-byline"><i class="fa-solid fa-user"></i>{{ $laporan->pelapor->nama_lengkap }}</span>
                            <span class="cl-btn cl-btn-sm cl-btn-blue ms-auto">
                                Baca Laporan<i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="cl-empty">
                        <i class="fa-regular fa-envelope-open cl-empty-ico"></i>
                        Belum ada laporan yang ditujukan kepadamu.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- kanan: Panduan Laporan Pribadi --}}
        <div class="col-lg-5">
            @include('laporan._panduan', ['untukGuru' => true])
        </div>
    </div>
@endsection
