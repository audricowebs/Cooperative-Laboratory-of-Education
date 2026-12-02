@extends('layout.app')

@section('title', 'Galeri Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    <div class="mb-4">
        <h2 class="cl-h2">Galeri Karya Siswa</h2>
        @guest
            <p class="cl-desc mb-0">Jelajahi portofolio karya siswa PPLG. <a href="{{ route('login') }}">Masuk</a> untuk memberi apresiasi.</p>
        @endguest
    </div>

    {{-- kartu karya full-width: nama pembuat (link ke profil siswa) + deskripsi di kiri, judul + bintang di kanan --}}
    <div class="d-flex flex-column gap-3">
        @forelse ($daftarKarya as $karya)
            @php $rataRata = $karya->apresiasi->avg('rating'); @endphp
            <div class="cl-task" style="display: flex; gap: 18px;">
                <div style="flex: 1 1 50%; min-width: 0;">
                    <div class="cl-k">Nama Pembuat</div>
                    <div class="cl-v mb-2">
                        <a href="{{ route('profil.show', $karya->user_id) }}" class="text-decoration-none">{{ $karya->user->nama_lengkap }}</a>
                        <a href="{{ route('profil.show', $karya->user_id) }}" class="cl-btn cl-btn-sm ms-2">Profil Siswa</a>
                    </div>
                    <div class="cl-desc"><div class="cl-clamp">{{ $karya->deskripsi }}</div></div>
                </div>
                <div style="flex: 1 1 50%; display: flex; flex-direction: column;">
                    <a href="{{ route('karya.publik.show', $karya->id) }}" class="cl-h-card text-decoration-none">{{ $karya->judul }}</a>
                    <div class="mt-auto text-end">
                        <i class="fa-solid fa-star me-1" style="color: #f5b301;"></i>
                        <strong>{{ $rataRata !== null ? number_format((float) $rataRata, 1) : '-' }}</strong>
                    </div>
                </div>
            </div>
        @empty
            <div class="cl-empty">Belum ada karya yang dipamerkan.</div>
        @endforelse
    </div>
@endsection
