{{-- isi halaman detail karya, dipakai guru, murid, dan tamu. $ruteKembali = nama route halaman daftar karya --}}
@php
    $ekstensi = $karya->berkas ? strtolower(pathinfo(parse_url($karya->berkas, PHP_URL_PATH), PATHINFO_EXTENSION)) : '';
    $ikon = 'fa-palette';
    $label = 'Deskripsi';
    // video cuma diputar kalau formatnya didukung browser (mp4 / webm), sisanya lewat tombol buka berkas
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
    } else {
        $jenis = 'tanpa';
    }
    $rataRata = $karya->apresiasi->avg('rating');
    $jumlahApresiasi = $karya->apresiasi->count();
    $pembuat = $karya->user;
    $bisaDiputar = $jenis == 'video' && in_array($ekstensi, ['mp4', 'webm']);
@endphp

<div class="cl-page-head">
    <a href="{{ route($ruteKembali) }}" class="cl-btn-outline">
        <i class="fa-solid fa-arrow-left"></i>Kembali
    </a>
    <span class="cl-tag"><i class="fa-solid {{ $ikon }}"></i>Karya {{ $label }}</span>

    {{-- pemilik karya (murid) bisa mengedit karyanya sendiri; hapus karya hanya guru/admin --}}
    @php
        $pemilikKarya = Auth::check() && Auth::user()->role === 'murid' && (int) $karya->user_id === (int) Auth::id();
        $bisaHapusKarya = Auth::check() && in_array(Auth::user()->role, ['guru', 'admin']);
    @endphp
    @if ($pemilikKarya)
        <div class="d-flex gap-2 ms-auto">
            <a href="{{ route('murid.karya.edit', $karya->id) }}" class="cl-btn cl-btn-gray">
                <i class="fa-solid fa-pen"></i>Edit Karya
            </a>
        </div>
    @elseif ($bisaHapusKarya)
        {{-- apresiasi untuk karya ini ikut terhapus --}}
        <div class="d-flex gap-2 ms-auto">
            <form action="{{ route(Auth::user()->role . '.karya.destroy', $karya->id) }}" method="POST"
                onsubmit="return confirm('Hapus karya ini? Apresiasi yang masuk juga akan terhapus dan tidak bisa dibatalkan.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="cl-btn cl-btn-top">
                    <i class="fa-solid fa-trash"></i>Hapus Karya
                </button>
            </form>
        </div>
    @endif
</div>

{{-- status persetujuan: hanya pembuat dan penyetuju yang bisa membuka karya yang belum disetujui --}}
@php $bisaMenyetujui = Auth::check() && $karya->status !== 'disetujui' && $karya->penyetujuBoleh(Auth::user()); @endphp
@if ($karya->status === 'menunggu')
    <div class="cl-alert cl-alert-warn mb-4">
        <i class="fa-solid fa-hourglass-half"></i>
        @if ($pemilikKarya)
            <span>Karya ini masih menunggu persetujuan wali kelas. Setelah disetujui, karya akan tampil di galeri semua orang dan bisa diberi apresiasi.</span>
        @elseif ($bisaMenyetujui)
            <span>Karya ini menunggu persetujuanmu. <a href="{{ route('persetujuan.index') }}">Periksa sekarang</a>.</span>
        @endif
    </div>
@elseif ($karya->status === 'ditolak' && $pemilikKarya)
    <div class="cl-alert cl-alert-danger mb-4">
        <i class="fa-solid fa-rotate-left"></i>
        <div>
            <strong>Karya dikembalikan oleh wali kelas.</strong>
            @if ($karya->catatan_wali)
                <div class="mt-1">{!! nl2br(e($karya->catatan_wali)) !!}</div>
            @endif
            <form action="{{ route('murid.karya.kirimulang', $karya->id) }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="cl-btn cl-btn-sm cl-btn-blue">
                    <i class="fa-solid fa-paper-plane"></i>Kirim Ulang
                </button>
            </form>
        </div>
    </div>
@endif

{{-- judul, pembuat, dan nilai apresiasi saat ini --}}
<div class="cl-detail-head mb-4">
    <div class="cl-k mb-1">Detail Karya</div>
    <h1 class="cl-heading">{{ $karya->judul }}</h1>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
        <div class="cl-orang cl-orang-besar">
            @include('karya._avatar', ['orang' => $pembuat])
            <div>
                <div class="cl-k">Pembuat</div>
                <a href="{{ route('siswa.publik', $pembuat->username) }}" class="cl-orang-nama cl-link-aktif">{{ $pembuat->nama_lengkap }}</a>
            </div>
            @if (! empty($pembuat->kelas->nama_kelas))
                <span class="cl-tag"><i class="fa-solid fa-users"></i>{{ $pembuat->kelas->nama_kelas }}</span>
            @endif
        </div>
        <span class="cl-karya-ringkas">
            <i class="fa-solid fa-star"></i>
            <strong>{{ $rataRata !== null ? number_format((float) $rataRata, 1) : '-' }}</strong>
            {{ $jumlahApresiasi }} apresiasi
        </span>
    </div>
</div>

<div class="cl-detail-layout">
    {{-- pratinjau karya --}}
    <div class="cl-karya-pratinjau cl-sampul-{{ $karya->id % 5 }} cl-area-pratinjau">
        @if ($jenis == 'gambar')
            <img src="{{ $karya->berkasUrl() }}" alt="{{ $karya->judul }}">
        @elseif ($bisaDiputar)
            <video controls preload="metadata" src="{{ $karya->berkasUrl() }}"></video>
        @else
            <i class="fa-solid {{ $ikon }} cl-pratinjau-ico"></i>
            <div class="cl-k">
                @if ($jenis == 'tautan')
                    Karya ini berupa tautan
                @elseif ($jenis == 'dokumen')
                    Dokumen {{ strtoupper($ekstensi) }}
                @else
                    Karya ini berupa deskripsi
                @endif
            </div>
        @endif
    </div>

    {{-- panel samping: tombol buka karya + form apresiasi --}}
    <div class="cl-detail-samping cl-area-samping">
        <div class="cl-panel">
            <h2 class="cl-h2 mb-3">Buka Karya</h2>

            <div class="cl-buka-baris">
                <div class="cl-k">Tautan</div>
                @if ($karya->tautan)
                    <a href="{{ $karya->tautan }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-blue cl-buka-btn">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka Tautan
                    </a>
                    <div class="cl-buka-url">{{ $karya->tautan }}</div>
                @else
                    <div class="cl-tidak-ada"><i class="fa-solid fa-link-slash"></i>Tidak ada tautan</div>
                @endif
            </div>

            <div class="cl-buka-baris">
                <div class="cl-k">Berkas</div>
                @if ($karya->berkas)
                    <a href="{{ $karya->berkasUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-gray cl-buka-btn">
                        <i class="fa-solid {{ $ikon }}"></i>Buka Berkas
                    </a>
                    <div class="cl-buka-url">{{ basename(parse_url($karya->berkas, PHP_URL_PATH)) }}</div>
                @else
                    <div class="cl-tidak-ada"><i class="fa-solid fa-paperclip"></i>Tidak ada berkas</div>
                @endif
            </div>
        </div>

        @include('karya._apresiasi')
    </div>

    <div class="cl-panel cl-area-deskripsi">
        <h2 class="cl-h2 mb-3">Deskripsi Karya</h2>
        <div class="cl-desc cl-desc-long">{!! nl2br(e($karya->deskripsi)) !!}</div>
    </div>

    {{-- daftar apresiasi: nama dan bintang --}}
    <div class="cl-panel cl-area-ulasan">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="cl-h2 mb-0">Apresiasi</h2>
            <span class="cl-k">{{ $jumlahApresiasi }} apresiasi</span>
        </div>
        @forelse ($karya->apresiasi as $apresiasi)
            <div class="cl-ulasan">
                @include('karya._avatar', ['orang' => $apresiasi->user])
                <div class="cl-ulasan-isi">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="cl-ulasan-nama">{{ $apresiasi->user->nama_lengkap }}</span>
                        <span class="cl-bintang">@include('karya._bintang', ['nilai' => $apresiasi->rating])</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="cl-belum">
                <i class="fa-regular fa-heart"></i>
                <span>Belum ada apresiasi. Jadilah yang pertama memberi semangat untuk karya ini!</span>
            </div>
        @endforelse
    </div>
</div>

@include('komentar._diskusi', ['model' => $karya, 'jenis' => 'karya'])
