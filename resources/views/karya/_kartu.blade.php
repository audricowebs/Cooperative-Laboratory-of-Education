{{-- kartu karya untuk grid galeri.
    $ruteDetail = nama route halaman detail, $pembuat (opsional) = user pembuat karya, $urutan = posisi asli kartu --}}
@php
    $pembuat = $pembuat ?? $karya->user;
    // jenis karya ditentukan dari ekstensi berkas; kalau tidak ada berkas, lihat tautan
    $ekstensi = $karya->berkas ? strtolower(pathinfo(parse_url($karya->berkas, PHP_URL_PATH), PATHINFO_EXTENSION)) : '';
    $jenis = 'tanpa';
    $ikon = 'fa-palette';
    $label = 'Deskripsi';
    if (in_array($ekstensi, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        $jenis = 'gambar';
        $ikon = 'fa-image';
        $label = 'Foto';
    } elseif (in_array($ekstensi, ['mp4', 'mov', 'avi', 'webm'])) {
        $jenis = 'video';
        $ikon = 'fa-video';
        $label = 'Video';
    } elseif ($ekstensi !== '') {
        $jenis = 'dokumen';
        $ikon = 'fa-file-lines';
        $label = 'Dokumen';
    } elseif ($karya->tautan) {
        $jenis = 'tautan';
        $ikon = 'fa-link';
        $label = 'Tautan';
    }
    $rataRata = $karya->apresiasi->avg('rating');
    $jumlah = $karya->apresiasi->count();
@endphp

<article class="cl-task cl-karya karya-item" data-href="{{ route($ruteDetail, $karya->id) }}"
    data-urutan="{{ $urutan ?? 0 }}" data-rating="{{ $rataRata !== null ? number_format((float) $rataRata, 2, '.', '') : -1 }}"
    data-jumlah="{{ $jumlah }}"
    data-cari="{{ strtolower($karya->judul . ' ' . $pembuat->nama_lengkap . ' ' . strip_tags((string) $karya->deskripsi)) }}">
    <div class="cl-karya-sampul cl-sampul-{{ $karya->id % 5 }}">
        @if ($jenis == 'gambar')
            <img src="{{ $karya->berkasUrl() }}" alt="Sampul {{ $karya->judul }}" loading="lazy">
        @else
            <i class="fa-solid {{ $ikon }} cl-karya-sampul-ico"></i>
        @endif
        <span class="cl-karya-jenis"><i class="fa-solid {{ $ikon }}"></i>{{ $label }}</span>
        {{-- karya milik sendiri yang belum disetujui diberi tanda status --}}
        @if ($karya->status !== 'disetujui')
            @php $menungguAcc = $karya->status === 'menunggu'; @endphp
            <span class="cl-karya-status {{ $menungguAcc ? 'is-menunggu' : 'is-ditolak' }}">
                <i class="fa-solid {{ $menungguAcc ? 'fa-hourglass-half' : 'fa-rotate-left' }}"></i>
                {{ $menungguAcc ? 'Menunggu ACC' : 'Ditolak' }}
            </span>
        @endif
        <span class="cl-karya-nilai">
            @if ($rataRata !== null)
                <i class="fa-solid fa-star"></i>{{ number_format((float) $rataRata, 1) }}<small>({{ $jumlah }})</small>
            @else
                <i class="fa-regular fa-star"></i>Baru
            @endif
        </span>
    </div>
    <div class="cl-karya-badan">
        <h3 class="cl-h3-karya">
            <a href="{{ route($ruteDetail, $karya->id) }}" class="cl-h-card cl-link-aktif">{{ $karya->judul }}</a>
        </h3>
        <div class="cl-desc"><div class="cl-clamp">{{ $karya->deskripsi }}</div></div>
        <div class="cl-karya-footer">
            <a href="{{ route('siswa.publik', $pembuat->username) }}" class="cl-orang" title="Lihat profil {{ $pembuat->nama_lengkap }}">
                @include('karya._avatar', ['orang' => $pembuat])
                <span class="cl-orang-nama cl-link-aktif">{{ $pembuat->nama_lengkap }}</span>
            </a>
            <a href="{{ route($ruteDetail, $karya->id) }}" class="cl-btn cl-btn-sm cl-btn-blue ms-auto">Lihat Karya</a>
        </div>
    </div>
</article>
