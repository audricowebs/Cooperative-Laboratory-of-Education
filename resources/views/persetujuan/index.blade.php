@extends('layout.app')

@section('title', 'Persetujuan Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('guru.karya.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <span class="cl-tag"><i class="fa-solid fa-stamp"></i>Persetujuan Karya</span>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Pemeriksaan Karya Murid</div>
        <h1 class="cl-heading">Persetujuan Karya</h1>
        <p class="cl-ket mt-2 mb-0">Karya murid baru tampil di galeri semua orang setelah kamu menyetujuinya. Yang ditolak akan dikembalikan ke murid beserta catatanmu supaya bisa diperbaiki dan dikirim ulang.</p>
    </div>

    <div class="cl-alert cl-alert-warn mb-4">
        <i class="fa-solid fa-circle-info"></i>
        <span>Setujui jika karya layak dipamerkan. Kalau perlu diperbaiki, tulis alasan penolakan yang jelas supaya murid tahu apa yang harus dibenahi.</span>
    </div>

    @forelse ($daftarKarya as $karya)
        @php
            $ruteDetail = 'guru.karya.show';
            $ekstensi = $karya->berkas ? strtolower(pathinfo(parse_url($karya->berkas, PHP_URL_PATH), PATHINFO_EXTENSION)) : '';
            $jenisGambar = in_array($ekstensi, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        @endphp
        <div class="cl-task cl-approval mb-3">
            <div class="cl-approval-sampul cl-sampul-{{ $karya->id % 5 }}">
                @if ($jenisGambar)
                    <img src="{{ $karya->berkasUrl() }}" alt="Pratinjau {{ $karya->judul }}" loading="lazy">
                @else
                    <i class="fa-solid fa-palette cl-karya-sampul-ico"></i>
                @endif
            </div>
            <div class="cl-approval-isi">
                <h3 class="cl-h3-karya">
                    <a href="{{ route($ruteDetail, $karya->id) }}" class="cl-h-card cl-link-aktif">{{ $karya->judul }}</a>
                </h3>
                <div class="cl-karya-ringkas mt-1">
                    <span class="cl-orang">
                        @include('karya._avatar', ['orang' => $karya->user])
                        <span class="cl-orang-nama">{{ $karya->user->nama_lengkap }}</span>
                    </span>
                    <span class="cl-tag"><i class="fa-solid fa-users"></i>{{ $karya->user->kelas->nama_kelas ?? 'Tanpa kelas' }}</span>
                    <span class="cl-ket"><i class="fa-regular fa-clock"></i> Dikirim {{ $karya->created_at->diffForHumans() }}</span>
                </div>
                <div class="cl-desc mt-2"><div class="cl-clamp">{{ $karya->deskripsi }}</div></div>
            </div>
            <div class="cl-approval-aksi">
                {{-- setujui sekali klik: karya langsung tampil di semua galeri --}}
                <form action="{{ route('persetujuan.setujui', $karya->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="cl-btn cl-btn-sm cl-btn-blue w-100">
                        <i class="fa-solid fa-check"></i>Setujui
                    </button>
                </form>
                {{-- tolak wajib pakai alasan supaya murid tahu apa yang diperbaiki --}}
                <button type="button" class="cl-btn cl-btn-sm cl-btn-gray w-100" data-bs-toggle="collapse"
                    data-bs-target="#tolakKarya{{ $karya->id }}" aria-expanded="false">
                    <i class="fa-solid fa-rotate-left"></i>Tolak
                </button>
                <div class="collapse cl-approval-tolak" id="tolakKarya{{ $karya->id }}">
                    <form action="{{ route('persetujuan.tolak', $karya->id) }}" method="POST">
                        @csrf
                        <textarea name="catatan_wali" class="cl-input" rows="3" required
                            placeholder="Alasan penolakan (wajib), misal: foto kurang jelas, deskripsi terlalu singkat..."></textarea>
                        <button type="submit" class="cl-btn cl-btn-sm cl-btn-top w-100 mt-2">
                            <i class="fa-solid fa-paper-plane"></i>Kirim Catatan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="cl-panel">
            <div class="cl-empty">
                <i class="fa-solid fa-clipboard-check cl-empty-ico"></i>
                <h3 class="cl-h2">Tidak ada karya yang menunggu</h3>
                <p class="cl-ket mb-0">Semua karya sudah kamu periksa. Karya baru akan muncul di sini setelah murid mengirimkannya.</p>
            </div>
        </div>
    @endforelse

    {{-- riwayat karya yang sudah pernah diproses --}}
    @if ($riwayat->isNotEmpty())
        <div class="cl-panel mt-4">
            <h2 class="cl-h2 mb-3">Terakhir Kamu Periksa</h2>
            @foreach ($riwayat as $karyaRiwayat)
                <div class="cl-baris-orang mb-2">
                    <span class="cl-avatar">{{ strtoupper(substr($karyaRiwayat->user->nama_lengkap, 0, 1)) }}</span>
                    <div class="flex-grow-1" style="min-width: 0;">
                        <div>{{ $karyaRiwayat->judul }} <span class="cl-ket">({{ $karyaRiwayat->user->nama_lengkap }})</span></div>
                        <div class="cl-ket"><i class="fa-regular fa-clock"></i> {{ $karyaRiwayat->disetujui_pada?->translatedFormat('d M Y, H:i') }}</div>
                    </div>
                    <span class="cl-status {{ $karyaRiwayat->status === 'ditolak' ? 'is-ditolak' : 'is-disetujui' }}">
                        {{ $karyaRiwayat->status === 'ditolak' ? 'Ditolak' : 'Disetujui' }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif
@endsection
