@extends('layout.publik')

@section('title', $berita->judul)
@section('deskripsi', $berita->ringkasan ?: \Illuminate\Support\Str::limit($berita->isi, 150))

@section('content')
    <div class="cl-pub-head">
        <a href="{{ route('situs.berita', ['kategori' => $berita->kategori]) }}" class="cl-btn cl-btn-outline cl-btn-sm mb-3">
            <i class="fa-solid fa-arrow-left"></i>Kembali ke {{ $berita->labelKategori() }}
        </a>

        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="cl-tag cl-tag-mapel">{{ $berita->labelKategori() }}</span>
            <span class="cl-sub">
                <i class="fa-regular fa-calendar me-1"></i>{{ $berita->tanggal->translatedFormat('l, d F Y') }}
            </span>
            @if ($berita->lokasi)
                <span class="cl-sub"><i class="fa-solid fa-location-dot me-1"></i>{{ $berita->lokasi }}</span>
            @endif
        </div>

        <h1>{{ $berita->judul }}</h1>
        @if ($berita->ringkasan)
            <p>{{ $berita->ringkasan }}</p>
        @endif
    </div>

    <section class="cl-pub-section" style="padding-top: 24px;">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cl-pub-panel">
                    <div class="cl-pub-prose">{!! nl2br(e($berita->isi)) !!}</div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cl-pub-panel mb-3">
                    <div class="cl-k mb-3">Informasi</div>
                    <p class="cl-desc mb-2"><i class="fa-solid fa-tag me-2"></i>{{ $berita->labelKategori() }}</p>
                    <p class="cl-desc mb-2"><i class="fa-regular fa-calendar me-2"></i>{{ $berita->tanggal->translatedFormat('d F Y') }}</p>
                    @if ($berita->lokasi)
                        <p class="cl-desc mb-0"><i class="fa-solid fa-location-dot me-2"></i>{{ $berita->lokasi }}</p>
                    @endif
                </div>

                <div class="cl-pub-panel">
                    <div class="cl-k mb-2">Bagikan</div>
                    <p class="cl-desc">Salin tautan halaman ini untuk dibagikan.</p>
                    <button type="button" class="cl-btn cl-btn-outline cl-btn-md w-100" id="salinTautanBerita"
                        data-url="{{ url()->current() }}">
                        <i class="fa-solid fa-link"></i>Salin Tautan
                    </button>
                </div>
            </div>
        </div>
    </section>

    @if ($lainnya->isNotEmpty())
        <section class="cl-pub-section">
            <div class="cl-pub-section-head">
                <div>
                    <span class="cl-pub-eyebrow">Lainnya</span>
                    <h2>{{ $berita->labelKategori() }} Lain</h2>
                </div>
            </div>

            <div class="cl-pub-grid-3">
                @foreach ($lainnya as $item)
                    @include('publik.berita._kartu', ['item' => $item, 'warna' => $loop->index])
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        // salin tautan artikel ke clipboard, dengan fallback untuk browser lama
        document.getElementById('salinTautanBerita')?.addEventListener('click', function () {
            var tombol = this, url = tombol.dataset.url, teksAwal = tombol.innerHTML;

            function berhasil() {
                tombol.innerHTML = '<i class="fa-solid fa-check"></i>Tautan disalin';
                setTimeout(function () { tombol.innerHTML = teksAwal; }, 1800);
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(berhasil);
            } else {
                var input = document.createElement('input');
                input.value = url;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
                berhasil();
            }
        });
    </script>
@endpush
