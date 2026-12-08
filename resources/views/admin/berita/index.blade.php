@extends('layout.app')

@section('title', 'Berita & Agenda')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Berita &amp; Agenda</h2>
            <p class="cl-sub mb-0">
                Konten ini tampil di situs publik: beranda, halaman berita, dan halaman agenda.
            </p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Tulis Berita/Agenda
        </a>
    </div>

    <div class="cl-form-wrap">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.berita.index') }}"
                class="cl-btn cl-btn-sm {{ $kategori ? 'cl-btn-gray' : '' }}">Semua</a>
            <a href="{{ route('admin.berita.index', ['kategori' => 'berita']) }}"
                class="cl-btn cl-btn-sm {{ $kategori === 'berita' ? '' : 'cl-btn-gray' }}">Berita</a>
            <a href="{{ route('admin.berita.index', ['kategori' => 'agenda']) }}"
                class="cl-btn cl-btn-sm {{ $kategori === 'agenda' ? '' : 'cl-btn-gray' }}">Agenda</a>
        </div>

        <form action="{{ route('admin.berita.index') }}" method="GET" class="d-flex flex-wrap gap-2 mb-3">
            @if ($kategori)
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            <label for="cariBerita" class="visually-hidden">Cari judul</label>
            <input type="search" name="search" id="cariBerita" class="cl-input" style="max-width: 320px;"
                value="{{ $cari }}" placeholder="Cari judul...">
            <button type="submit" class="cl-btn cl-btn-gray cl-btn-md"><i class="fa-solid fa-magnifying-glass"></i>Cari</button>
        </form>

        @forelse ($daftarBerita as $berita)
            <div class="cl-task mb-3">
                <div class="cl-task-top">
                    <h3 class="cl-h-card">
                        <i class="fa-solid {{ $berita->kategori === 'agenda' ? 'fa-calendar-days' : 'fa-newspaper' }} me-2 cl-pintasan-iko i-amber"></i>
                        {{ $berita->judul }}
                    </h3>
                    <div class="d-flex flex-wrap gap-2">
                        @if ($berita->is_published)
                            <a href="{{ route('situs.berita.show', $berita) }}" target="_blank" rel="noopener"
                                class="cl-btn cl-btn-sm cl-btn-gray">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>Lihat
                            </a>
                        @endif
                        <a href="{{ route('admin.berita.edit', $berita) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                            <i class="fa-solid fa-pen"></i>Edit
                        </a>
                        <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST"
                            onsubmit="return confirm('Hapus berita/agenda ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                                <i class="fa-solid fa-trash"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="cl-tag {{ $berita->kategori === 'agenda' ? 'cl-tag-kelompok' : 'cl-tag-mapel' }}">
                        {{ $berita->labelKategori() }}
                    </span>
                    <span class="cl-tag">
                        <i class="fa-regular fa-calendar"></i>{{ $berita->tanggal->translatedFormat('d F Y') }}
                    </span>
                    @if ($berita->lokasi)
                        <span class="cl-tag"><i class="fa-solid fa-location-dot"></i>{{ $berita->lokasi }}</span>
                    @endif
                    @if ($berita->is_published)
                        <span class="cl-badge cl-badge-ok"><i class="fa-solid fa-circle-check"></i>Tayang</span>
                    @else
                        <span class="cl-badge cl-badge-deadline"><i class="fa-regular fa-eye-slash"></i>Draf</span>
                    @endif
                </div>

                <div class="cl-ket">
                    /berita/{{ $berita->slug }}
                    @if ($berita->ringkasan)
                        · {{ \Illuminate\Support\Str::limit($berita->ringkasan, 120) }}
                    @endif
                </div>
            </div>
        @empty
            <div class="cl-empty">
                Belum ada berita atau agenda. Klik <strong>Tulis Berita/Agenda</strong> untuk membuat yang pertama.
            </div>
        @endforelse

        <div class="mt-4">{{ $daftarBerita->links() }}</div>
    </div>
@endsection
