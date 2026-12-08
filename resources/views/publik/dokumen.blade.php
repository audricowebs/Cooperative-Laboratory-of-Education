@extends('layout.publik')

@section('title', 'Unduhan Dokumen')
@section('deskripsi', 'Dokumen resmi ' . config('sekolah.nama') . ' yang dapat diunduh publik.')

@section('content')
    <div class="cl-pub-head">
        <span class="cl-pub-eyebrow">Layanan</span>
        <h1>Unduhan Dokumen</h1>
        <p>Dokumen resmi sekolah yang biasa dibutuhkan siswa, orang tua, dan masyarakat: kalender akademik, tata tertib, formulir, dan profil sekolah.</p>
    </div>

    <section class="cl-pub-section" style="padding-top: 24px;">
        <div class="d-flex flex-column gap-3">
            @foreach ($dokumen as $item)
                <div class="cl-pub-dokumen">
                    <div class="cl-pub-dokumen-info">
                        <span class="cl-pub-dokumen-ico">
                            <i class="fa-solid fa-file-pdf"></i>
                        </span>
                        <div class="cl-pub-dokumen-isi">
                            <strong>{{ $item['judul'] }}</strong>
                            @if ($item['deskripsi'])
                                <span>{{ $item['deskripsi'] }}</span>
                            @endif
                            <span class="mt-1">
                                @if ($item['ada'])
                                    {{ strtoupper(pathinfo($item['file'], PATHINFO_EXTENSION)) }} · {{ $item['ukuran'] }}
                                @else
                                    Berkas belum diunggah
                                @endif
                            </span>
                        </div>
                    </div>

                    @if ($item['ada'])
                        <a href="{{ $item['url'] }}" class="cl-btn cl-btn-blue cl-btn-md" download>
                            <i class="fa-solid fa-download"></i>Unduh
                        </a>
                    @else
                        <span class="cl-tag"><i class="fa-solid fa-clock"></i>Belum tersedia</span>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="cl-box mt-4">
            <i class="fa-solid fa-circle-info me-2"></i>
            Dokumen resmi dikelola sekolah. Jika ada dokumen yang belum tersedia atau perlu diperbarui, silakan hubungi
            <a href="mailto:{{ config('sekolah.email') }}">{{ config('sekolah.email') }}</a>.
        </div>
    </section>
@endsection
