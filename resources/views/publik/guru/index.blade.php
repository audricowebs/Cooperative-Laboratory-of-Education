@extends('layout.publik')

@section('title', 'Direktori Guru')
@section('deskripsi', 'Daftar guru dan mata pelajaran yang diampu di ' . config('sekolah.nama') . '.')

@section('content')
    <div class="cl-pub-head">
        <span class="cl-pub-eyebrow">Tenaga Pendidik</span>
        <h1>Direktori Guru</h1>
        <p>Guru yang mengampu mata pelajaran di sekolah. Data kontak pribadi tidak ditampilkan di halaman publik.</p>
    </div>

    <section class="cl-pub-section" style="padding-top: 24px;">
        <form action="{{ route('situs.guru') }}" method="GET" class="d-flex flex-wrap gap-2 mb-4" role="search">
            <label for="cariGuru" class="visually-hidden">Cari guru atau mata pelajaran</label>
            <input type="search" name="q" id="cariGuru" class="cl-input" style="max-width: 340px;"
                value="{{ $cari }}" placeholder="Cari nama guru atau mata pelajaran...">
            <button type="submit" class="cl-btn cl-btn-blue cl-btn-md">
                <i class="fa-solid fa-magnifying-glass"></i>Cari
            </button>
            @if ($cari !== '')
                <a href="{{ route('situs.guru') }}" class="cl-btn cl-btn-gray cl-btn-md">Reset</a>
            @endif
        </form>

        @if ($daftarGuru->isEmpty())
            <div class="cl-empty">
                <i class="fa-solid fa-user-group cl-empty-ico"></i>
                {{ $cari !== '' ? 'Tidak ada guru yang cocok dengan pencarian "' . $cari . '".' : 'Data guru belum tersedia.' }}
            </div>
        @else
            <div class="cl-pub-guru-grid">
                @foreach ($daftarGuru as $guru)
                    <div class="cl-pub-guru">
                        @if ($guru->foto_profil)
                            <img src="{{ $guru->foto_profil }}" alt="Foto {{ $guru->nama_lengkap }}" class="cl-pub-guru-avatar">
                        @else
                            <span class="cl-pub-guru-avatar">
                                {{ strtoupper(substr($guru->nama_lengkap, 0, 2)) }}
                            </span>
                        @endif
                        <div class="cl-pub-guru-isi">
                            <strong>{{ $guru->nama_lengkap }}</strong>
                            <span>{{ $guru->mapelList->pluck('nama_mapel')->implode(', ') ?: 'Guru' }}</span>
                            @if ($guru->kelasDiwalikan->isNotEmpty())
                                <span class="d-inline-flex mt-2">
                                    <span class="cl-tag">
                                        <i class="fa-solid fa-people-roof"></i>
                                        Wali {{ $guru->kelasDiwalikan->pluck('nama_kelas')->implode(', ') }}
                                    </span>
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">{{ $daftarGuru->links() }}</div>
        @endif
    </section>
@endsection
