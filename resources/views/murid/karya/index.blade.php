@extends('layout.app')

@section('title', 'Galeri Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="cl-h2">Galeri Karya</h2>
        <a href="{{ route('murid.karya.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Tambah
        </a>
    </div>

    {{-- kartu karya full-width: nama pembuat + deskripsi di kiri, judul + bintang rata-rata di kanan --}}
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
                    <a href="{{ route('murid.karya.show', $karya->id) }}" class="cl-h-card text-decoration-none">{{ $karya->judul }}</a>
                    <div class="mt-auto text-end">
                        <i class="fa-solid fa-star me-1" style="color: #f5b301;"></i>
                        <strong>{{ $rataRata !== null ? number_format((float) $rataRata, 1) : '-' }}</strong>
                    </div>
                </div>
            </div>
        @empty
            <div class="cl-empty">Belum ada karya. Klik tombol <strong>Tambah</strong> untuk memamerkan karya pertamamu.</div>
        @endforelse
    </div>
@endsection
