@extends('layout.publik')

@section('title', 'Profil Sekolah')
@section('deskripsi', 'Profil, visi, misi, dan sejarah ' . config('sekolah.nama') . '.')

@section('content')
    <div class="cl-pub-head">
        <span class="cl-pub-eyebrow">Tentang Kami</span>
        <h1>Profil {{ config('sekolah.nama') }}</h1>
        <p>Identitas, arah, dan cerita singkat sekolah. Halaman ini menjadi rujukan awal bagi orang tua, calon siswa, dan mitra sekolah.</p>
    </div>

    <section class="cl-pub-section" style="padding-top: 28px;">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cl-pub-panel mb-4">
                    <div class="cl-pub-prose">
                        <h2>Sejarah Singkat</h2>
                        @foreach (config('sekolah.sejarah', []) as $paragraf)
                            <p>{{ $paragraf }}</p>
                        @endforeach
                    </div>
                </div>

                <div class="cl-pub-panel mb-4">
                    <div class="cl-pub-prose">
                        <h2>Visi</h2>
                        <p>{{ config('sekolah.visi') }}</p>

                        <h2>Misi</h2>
                        <ul>
                            @foreach (config('sekolah.misi', []) as $misi)
                                <li>{{ $misi }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="cl-pub-panel">
                    <div class="cl-pub-sambutan">
                        <span class="cl-pub-sambutan-avatar">
                            {{ strtoupper(substr(config('sekolah.kepala_sekolah.nama'), 0, 2)) }}
                        </span>
                        <div>
                            <div class="cl-k">Sambutan Kepala Sekolah</div>
                            <strong style="font-family: var(--cl-font-display); font-size: 15px; display: block; margin-bottom: 8px;">
                                {{ config('sekolah.kepala_sekolah.nama') }}
                            </strong>
                            <p class="cl-desc mb-0" style="line-height: 1.7;">
                                {{ config('sekolah.kepala_sekolah.sambutan') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cl-pub-panel mb-4">
                    <div class="cl-k mb-3">Sekolah dalam Angka</div>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="cl-desc">Siswa aktif</span>
                            <strong style="font-family: var(--cl-font-display); font-size: 18px;">{{ number_format($statistik['murid']) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="cl-desc">Guru</span>
                            <strong style="font-family: var(--cl-font-display); font-size: 18px;">{{ number_format($statistik['guru']) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="cl-desc">Kelas</span>
                            <strong style="font-family: var(--cl-font-display); font-size: 18px;">{{ number_format($statistik['kelas']) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="cl-desc">Karya dipamerkan</span>
                            <strong style="font-family: var(--cl-font-display); font-size: 18px;">{{ number_format($statistik['karya']) }}</strong>
                        </div>
                    </div>
                </div>

                <div class="cl-pub-panel">
                    <div class="cl-k mb-3">Kontak &amp; Lokasi</div>
                    <p class="cl-desc mb-2"><i class="fa-solid fa-location-dot me-2"></i>{{ config('sekolah.alamat') }}</p>
                    <p class="cl-desc mb-2"><i class="fa-solid fa-phone me-2"></i>{{ config('sekolah.telepon') }}</p>
                    <p class="cl-desc mb-2"><i class="fa-brands fa-whatsapp me-2"></i>{{ config('sekolah.whatsapp') }}</p>
                    <p class="cl-desc mb-2"><i class="fa-solid fa-envelope me-2"></i>{{ config('sekolah.email') }}</p>
                    <p class="cl-desc mb-3"><i class="fa-regular fa-clock me-2"></i>{{ config('sekolah.jam_operasional') }}</p>
                    <a href="{{ config('sekolah.maps_url') }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-outline cl-btn-md w-100">
                        <i class="fa-solid fa-map-location-dot"></i>Lihat di Peta
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cl-pub-cta">
        <div>
            <h2>Kenali guru dan kegiatan sekolah</h2>
            <p>Direktori guru dan kabar terbaru sekolah tersedia untuk publik.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('situs.guru') }}" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-user-group"></i>Direktori Guru
            </a>
            <a href="{{ route('situs.berita') }}" class="cl-btn cl-btn-outline cl-btn-lg">
                <i class="fa-solid fa-newspaper"></i>Berita
            </a>
        </div>
    </section>
@endsection
