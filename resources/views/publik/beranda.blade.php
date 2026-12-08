@extends('layout.publik')

@section('title', config('sekolah.tagline'))

@section('content')
    {{-- hero: identitas sekolah + statistik singkat --}}
    <section class="cl-pub-hero">
        <div class="cl-pub-hero-grid">
            <div>
                <span class="cl-pub-hero-label">
                    <i class="fa-solid fa-school"></i>Situs Resmi {{ config('sekolah.jenis') }}
                </span>
                <h1>{{ config('sekolah.nama') }}</h1>
                <p>{{ config('sekolah.deskripsi') }}</p>
                <div class="cl-pub-hero-aksi">
                    <a href="{{ route('situs.profil') }}" class="cl-btn cl-btn-lg">
                        <i class="fa-solid fa-book-open"></i>Profil Sekolah
                    </a>
                    <a href="{{ route('situs.berita') }}" class="cl-btn cl-btn-outline cl-btn-lg">
                        <i class="fa-solid fa-newspaper"></i>Berita &amp; Agenda
                    </a>
                </div>
            </div>

            <div class="cl-pub-stat-grid">
                <div class="cl-pub-stat">
                    <strong>{{ number_format($statistik['murid']) }}</strong>
                    <span>Siswa Aktif</span>
                </div>
                <div class="cl-pub-stat">
                    <strong>{{ number_format($statistik['guru']) }}</strong>
                    <span>Guru</span>
                </div>
                <div class="cl-pub-stat">
                    <strong>{{ number_format($statistik['kelas']) }}</strong>
                    <span>Kelas</span>
                </div>
                <div class="cl-pub-stat">
                    <strong>{{ number_format($statistik['karya']) }}</strong>
                    <span>Karya Dipamerkan</span>
                </div>
            </div>
        </div>
    </section>

    {{-- visi & misi + sambutan kepala sekolah --}}
    <section class="cl-pub-section">
        <div class="row g-4">
            <div class="col-lg-7">
                <span class="cl-pub-eyebrow">Tentang Kami</span>
                <h2 class="cl-h2 mt-2 mb-3" style="font-size: 26px;">Visi &amp; Misi</h2>
                <div class="cl-pub-prose">
                    <p><strong>Visi:</strong> {{ config('sekolah.visi') }}</p>
                    <p class="mb-2"><strong>Misi:</strong></p>
                    <ul>
                        @foreach (config('sekolah.misi', []) as $misi)
                            <li>{{ $misi }}</li>
                        @endforeach
                    </ul>
                </div>
                <a href="{{ route('situs.profil') }}" class="cl-btn cl-btn-outline cl-btn-md mt-2">
                    <i class="fa-solid fa-arrow-right"></i>Baca Profil Lengkap
                </a>
            </div>

            <div class="col-lg-5">
                <div class="cl-pub-panel h-100">
                    <div class="cl-pub-sambutan mb-3">
                        <span class="cl-pub-sambutan-avatar">
                            {{ strtoupper(substr(config('sekolah.kepala_sekolah.nama'), 0, 2)) }}
                        </span>
                        <div>
                            <div class="cl-k">Sambutan</div>
                            <strong style="font-family: var(--cl-font-display); font-size: 15px;">
                                {{ config('sekolah.kepala_sekolah.nama') }}
                            </strong>
                            <div class="cl-sub">Kepala Sekolah</div>
                        </div>
                    </div>
                    <p class="cl-desc mb-0" style="line-height: 1.7;">
                        {{ config('sekolah.kepala_sekolah.sambutan') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- berita terbaru --}}
    <section class="cl-pub-section">
        <div class="cl-pub-section-head">
            <div>
                <span class="cl-pub-eyebrow">Kabar Sekolah</span>
                <h2>Berita Terbaru</h2>
            </div>
            <a href="{{ route('situs.berita') }}" class="cl-btn cl-btn-gray cl-btn-md">
                Lihat Semua<i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        @if ($berita->isNotEmpty())
            <div class="cl-pub-grid-3">
                @foreach ($berita as $item)
                    @include('publik.berita._kartu', ['item' => $item, 'warna' => $loop->index])
                @endforeach
            </div>
        @else
            <div class="cl-empty">
                <i class="fa-regular fa-newspaper cl-empty-ico"></i>
                Belum ada berita yang dipublikasikan.
            </div>
        @endif
    </section>

    {{-- agenda mendatang + guru --}}
    <section class="cl-pub-section">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="cl-pub-section-head mb-3">
                    <div>
                        <span class="cl-pub-eyebrow">Jadwal Kegiatan</span>
                        <h2>Agenda Mendatang</h2>
                    </div>
                    <a href="{{ route('situs.berita', ['kategori' => 'agenda']) }}" class="cl-btn cl-btn-gray cl-btn-sm">
                        Semua Agenda
                    </a>
                </div>

                @if ($agenda->isNotEmpty())
                    <div class="cl-pub-agenda">
                        @foreach ($agenda as $item)
                            <a href="{{ route('situs.berita.show', $item) }}" class="cl-pub-agenda-item">
                                <span class="cl-pub-tanggal">
                                    <strong>{{ $item->tanggal->format('d') }}</strong>
                                    <span>{{ $item->tanggal->translatedFormat('M') }}</span>
                                </span>
                                <span class="cl-pub-agenda-isi">
                                    <strong>{{ $item->judul }}</strong>
                                    <span class="cl-sub d-block mt-1">
                                        @if ($item->lokasi)
                                            <i class="fa-solid fa-location-dot me-1"></i>{{ $item->lokasi }}
                                        @else
                                            <i class="fa-regular fa-calendar me-1"></i>{{ $item->tanggal->translatedFormat('l, d F Y') }}
                                        @endif
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="cl-empty">
                        <i class="fa-regular fa-calendar cl-empty-ico"></i>
                        Belum ada agenda mendatang.
                    </div>
                @endif
            </div>

            <div class="col-lg-5">
                <div class="cl-pub-section-head mb-3">
                    <div>
                        <span class="cl-pub-eyebrow">Tenaga Pendidik</span>
                        <h2>Guru Kami</h2>
                    </div>
                    <a href="{{ route('situs.guru') }}" class="cl-btn cl-btn-gray cl-btn-sm">Semua</a>
                </div>

                @if ($guru->isNotEmpty())
                    <div class="cl-pub-guru-grid" style="grid-template-columns: 1fr;">
                        @foreach ($guru as $orang)
                            <div class="cl-pub-guru">
                                @if ($orang->foto_profil)
                                    <img src="{{ $orang->foto_profil }}" alt="Foto {{ $orang->nama_lengkap }}" class="cl-pub-guru-avatar">
                                @else
                                    <span class="cl-pub-guru-avatar">
                                        {{ strtoupper(substr($orang->nama_lengkap, 0, 2)) }}
                                    </span>
                                @endif
                                <div class="cl-pub-guru-isi">
                                    <strong>{{ $orang->nama_lengkap }}</strong>
                                    <span>{{ $orang->mapelList->pluck('nama_mapel')->implode(', ') ?: 'Guru' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="cl-empty">Data guru belum tersedia.</div>
                @endif
            </div>
        </div>
    </section>

    {{-- ajakan melihat galeri karya --}}
    <section class="cl-pub-cta">
        <div>
            <h2>Lihat karya siswa</h2>
            <p>Tugas kelompok, proyek akhir, dan hasil belajar lain yang sudah disetujui wali kelas dipamerkan di galeri publik.</p>
        </div>
        <a href="{{ route('karya.publik') }}" class="cl-btn cl-btn-lg">
            <i class="fa-solid fa-images"></i>Buka Galeri Karya
        </a>
    </section>
@endsection
