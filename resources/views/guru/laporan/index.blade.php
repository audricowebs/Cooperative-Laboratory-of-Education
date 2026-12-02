@extends('layout.app')

@section('title', 'Laporan Pribadi')
@section('page-title', 'Laporan Pribadi')

@section('content')
    <div class="row g-4">
        {{-- kiri: daftar laporan yang ditujukan ke guru ini (privat) --}}
        <div class="col-lg-7">
            <div class="d-flex flex-column gap-3">
                @forelse ($daftarLaporan as $laporan)
                    <a href="{{ route('guru.laporan.show', $laporan->id) }}" class="cl-task">
                        <div class="cl-k mb-1">Jenis masalah</div>
                        {{-- kotak jenis masalah (kotak putih rounded sesuai Figma) --}}
                        <div class="mb-2" style="border: 1px solid #d6d6d6; border-radius: 10px; padding: 6px 10px; background: #fff; font-size: 13px;">
                            {{ $laporan->jenis_masalah }}
                        </div>
                        <div class="cl-desc"><div class="cl-clamp">{{ $laporan->deskripsi }}</div></div>
                    </a>
                @empty
                    <div class="cl-empty">Belum ada laporan yang ditujukan kepadamu.</div>
                @endforelse
            </div>
        </div>

        {{-- kanan: Panduan Laporan Pribadi --}}
        <div class="col-lg-5">
            <div class="cl-panel h-100">
                <h2 class="cl-h2 text-center mb-3">Panduan<br>Laporan Pribadi</h2>
                <p class="mb-4" style="font-size: 12.5px;">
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
