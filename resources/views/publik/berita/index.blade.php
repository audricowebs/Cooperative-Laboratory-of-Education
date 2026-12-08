@extends('layout.publik')

@section('title', $kategori === 'agenda' ? 'Agenda Sekolah' : 'Berita Sekolah')
@section('deskripsi', 'Berita dan agenda kegiatan ' . config('sekolah.nama') . '.')

@section('content')
    <div class="cl-pub-head">
        <span class="cl-pub-eyebrow">Kabar Sekolah</span>
        <h1>{{ $kategori === 'agenda' ? 'Agenda Sekolah' : 'Berita Sekolah' }}</h1>
        <p>Kegiatan, pengumuman publik, dan agenda mendatang yang bisa diikuti masyarakat.</p>
    </div>

    <section class="cl-pub-section" style="padding-top: 24px;">
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('situs.berita') }}"
                class="cl-btn cl-btn-md {{ $kategori === 'berita' ? '' : 'cl-btn-gray' }}">
                <i class="fa-solid fa-newspaper"></i>Berita
            </a>
            <a href="{{ route('situs.berita', ['kategori' => 'agenda']) }}"
                class="cl-btn cl-btn-md {{ $kategori === 'agenda' ? '' : 'cl-btn-gray' }}">
                <i class="fa-solid fa-calendar-days"></i>Agenda
            </a>
        </div>

        @if ($daftar->isEmpty())
            <div class="cl-empty">
                <i class="fa-regular fa-newspaper cl-empty-ico"></i>
                Belum ada {{ $kategori === 'agenda' ? 'agenda' : 'berita' }} yang dipublikasikan.
            </div>
        @else
            <div class="cl-pub-grid-3">
                @foreach ($daftar as $item)
                    @include('publik.berita._kartu', ['item' => $item, 'warna' => $loop->index])
                @endforeach
            </div>

            <div class="mt-4">{{ $daftar->links() }}</div>
        @endif
    </section>
@endsection
