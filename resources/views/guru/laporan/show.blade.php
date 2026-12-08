@extends('layout.app')

@section('title', 'Detail Laporan')
@section('page-title', 'Laporan Pribadi')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('guru.laporan.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    {{-- peringatan huruf kapital sesuai Figma --}}
    <div class="cl-alert cl-alert-warn mb-4">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span><strong>TOLONG BACA PANDUAN YANG ADA DI SEBELAH KANAN SEBELUM BERTINDAK</strong></span>
    </div>

    <div class="row g-3">
        {{-- kiri: detail laporan (hanya dibaca, tanpa form) --}}
        <div class="col-lg-8">
            <div class="cl-panel mb-3">
                <div class="cl-k mb-1">Jenis Masalah</div>
                <h1 class="cl-heading">{{ $laporan->jenis_masalah }}</h1>
                <div class="cl-byline mt-2">
                    <i class="fa-regular fa-clock"></i>Dilaporkan {{ $laporan->created_at->translatedFormat('l, d F Y, H:i') }}
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="cl-panel h-100">
                        <h2 class="cl-h2 mb-3">Deskripsi Laporan</h2>
                        <div class="cl-box cl-box-long">{!! nl2br(e($laporan->deskripsi)) !!}</div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cl-panel mb-3">
                        <h2 class="cl-h2 mb-3">Bukti</h2>
                        {{-- kotak bukti: gambar bisa diklik untuk membuka ukuran penuh --}}
                        @if ($laporan->bukti_png)
                            <a href="{{ $laporan->buktiUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-bukti" title="Buka gambar bukti">
                                <img src="{{ $laporan->buktiUrl() }}" alt="Bukti laporan">
                            </a>
                            <small class="cl-field-hint">Klik gambar untuk membuka ukuran penuh.</small>
                        @else
                            <div class="cl-bukti-kosong">
                                <i class="fa-regular fa-image"></i>
                                Tidak ada bukti yang dilampirkan
                            </div>
                        @endif
                    </div>

                    <div class="cl-panel">
                        <h2 class="cl-h2 mb-3">Identitas</h2>
                        <div class="cl-info-list">
                            <div>
                                <i class="fa-solid fa-user"></i>
                                <div><span>Nama Pelapor</span><strong>{{ $laporan->pelapor->nama_lengkap }}</strong></div>
                            </div>
                            <div>
                                <i class="fa-solid fa-phone"></i>
                                <div>
                                    <span>Nomor Telepon Pelapor</span>
                                    <strong><a href="tel:{{ $laporan->telp_pelapor }}">{{ $laporan->telp_pelapor }}</a></strong>
                                </div>
                            </div>
                        </div>
                        <small class="cl-field-hint mt-3">Tindak lanjut dilakukan di luar aplikasi dengan menghubungi pelapor.</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- kanan: Panduan Laporan Pribadi --}}
        <div class="col-lg-4">
            @include('laporan._panduan', ['untukGuru' => true])
        </div>
    </div>
@endsection
