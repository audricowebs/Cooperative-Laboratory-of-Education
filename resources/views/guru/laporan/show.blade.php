@extends('layout.app')

@section('title', 'Detail Laporan')
@section('page-title', 'Laporan Pribadi')

@section('content')
    <div class="row g-4">
        {{-- kiri: detail laporan (hanya dibaca, tanpa form) --}}
        <div class="col-lg-8">
            <div class="cl-panel">
                <div class="d-flex justify-content-start mb-2">
                    <a href="{{ route('guru.laporan.index') }}" class="cl-btn-outline">
                        <i class="fa-solid fa-arrow-left"></i>Kembali
                    </a>
                </div>

                {{-- peringatan huruf kapital sesuai Figma --}}
                <p class="fw-bold text-center mb-4" style="font-family: var(--cl-font-ui); font-size: 12px;">
                    TOLONG BACA PANDUAN YANG ADA DI SEBELAH KANAN SEBELUM BERTINDAK
                </p>

                <div class="mb-3">
                    <label class="cl-label">Jenis masalah</label>
                    <input type="text" class="cl-input" value="{{ $laporan->jenis_masalah }}" readonly>
                </div>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="cl-label">Deskripsi Laporan</label>
                        <div class="cl-box" style="min-height: 260px;">{!! nl2br(e($laporan->deskripsi)) !!}</div>
                    </div>
                    <div class="col-md-5">
                        {{-- kotak bukti (Figma: kotak abu besar "PNG") --}}
                        @if ($laporan->bukti_png)
                            <a href="{{ $laporan->bukti_png }}" target="_blank">
                                <div class="cl-box text-center d-flex align-items-center justify-content-center" style="min-height: 200px;">
                                    <img src="{{ $laporan->bukti_png }}" alt="Bukti laporan" class="img-fluid rounded" style="max-height: 200px;">
                                </div>
                            </a>
                        @else
                            <div class="cl-box text-center d-flex align-items-center justify-content-center"
                                style="min-height: 200px; font-size: 24px; color: #555;">PNG</div>
                        @endif

                        <div class="cl-box mt-3">
                            <div class="text-center mb-2" style="font-family: var(--cl-font-ui); font-weight: 500;">Identitas</div>
                            <div class="cl-k">Nama pelapor:</div>
                            <div class="cl-v mb-2">{{ $laporan->pelapor->nama_lengkap }}</div>
                            <div class="cl-k">Nomor Telephone Pelapor:</div>
                            <div class="cl-v mb-2">{{ $laporan->telp_pelapor }}</div>
                            <div class="cl-k">Nomor Telephone Pelaku:</div>
                            <div class="cl-v">{{ $laporan->telp_pelaku ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="cl-k mt-3">
                    Dilaporkan {{ $laporan->created_at->translatedFormat('l, d F Y, H:i') }} — tindak lanjut dilakukan di luar aplikasi dengan menghubungi pelapor.
                </div>
            </div>
        </div>

        {{-- kanan: Panduan Laporan Pribadi --}}
        <div class="col-lg-4">
            <div class="cl-panel h-100">
                <h2 class="cl-h2 text-center mb-3">Panduan<br>Laporan Pribadi</h2>
                <p class="mb-0" style="font-size: 12.5px;">
                    Ini adalah tempat dimana murid membuat laporan secara pribadi, berupa laporan perundungan, pemerasan,
                    indikasi kecurangan, atau perilaku tidak pantas oleh murid lainnya. Laporan harus ditindaklanjuti,
                    sekecil apa pun. Guru perlu memahami perasaan murid dan pelaku, boleh menghubungi pelapor lewat
                    nomor telepon yang diinput, dan perlu menegur pelapor jika laporannya palsu. Tindak lanjut dilakukan
                    di luar aplikasi dengan menghubungi pelapor.
                </p>
            </div>
        </div>
    </div>
@endsection
