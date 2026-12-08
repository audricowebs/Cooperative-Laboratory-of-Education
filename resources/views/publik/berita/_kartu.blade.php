{{-- kartu berita/agenda. $item = App\Models\Berita, $warna = nomor urut gradien sampul --}}
@php
    $ikon = $item->kategori === 'agenda' ? 'fa-calendar-days' : 'fa-newspaper';
    $warna = ($warna ?? 0) % 5;
@endphp

<a href="{{ route('situs.berita.show', $item) }}" class="cl-pub-kartu">
    <div class="cl-pub-cover cl-sampul-{{ $warna }}">
        <i class="fa-solid {{ $ikon }}"></i>
        <span class="cl-tag">{{ $item->labelKategori() }}</span>
        <span class="cl-pub-cover-tanggal">{{ $item->tanggal->translatedFormat('d M Y') }}</span>
    </div>
    <div class="cl-pub-kartu-isi">
        <h3>{{ $item->judul }}</h3>
        @if ($item->ringkasan)
            <p class="cl-desc cl-clamp">{{ $item->ringkasan }}</p>
        @endif
        <div class="cl-pub-meta mt-auto">
            @if ($item->kategori === 'agenda' && $item->lokasi)
                <span><i class="fa-solid fa-location-dot me-1"></i>{{ $item->lokasi }}</span>
            @endif
            <span><i class="fa-solid fa-arrow-right me-1"></i>Selengkapnya</span>
        </div>
    </div>
</a>
