@extends('layout.app')

@section('title', 'Kelompok Belajar')
@section('page-title', 'Kelompok Belajar')

@section('content')
    {{-- filter berdasarkan mata pelajaran --}}
    <div class="cl-pills mb-4">
        <a href="{{ route('murid.kelompok.index') }}" class="cl-pill {{ $mapelId > 0 ? '' : 'active' }}">Semua</a>
        @foreach ($daftarMapel as $mapel)
            <a href="{{ route('murid.kelompok.index', ['mapel' => $mapel->id]) }}"
                class="cl-pill {{ $mapelId == $mapel->id ? 'active' : '' }}">{{ $mapel->nama_mapel }}</a>
        @endforeach
    </div>

    <h2 class="cl-h2 mb-3">Kelompok Belajar :</h2>

    <div class="cl-grid">
        @forelse ($daftarKelompok as $kelompok)
            <div class="cl-task">
                <h3 class="cl-h-card text-center">Kelompok {{ $kelompok->nomor }}</h3>
                <div class="cl-task-meta justify-content-center">
                    <span class="cl-tag">{{ $kelompok->mapel->nama_mapel ?? '-' }}</span>
                </div>
                <div class="cl-desc">
                    <div class="cl-clamp">{{ $kelompok->deskripsi }}</div>
                </div>
                <div class="small mt-2" style="color: #777;">Anggota Kelompok</div>
                <div class="mt-1" style="background: #fff; border: 1px solid #d9d9d9; border-radius: 6px; padding: 8px 10px; font-size: 12px;">
                    @forelse ($kelompok->anggotaKelompok as $anggota)
                        <div>{{ $anggota->user->nama_lengkap }}</div>
                    @empty
                        <div style="color: #777;">Belum ada anggota.</div>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">
                @if ($mapelId > 0)
                    Belum ada kelompok untuk mata pelajaran ini.
                @else
                    Kamu belum tergabung dalam kelompok apa pun.
                @endif
            </div>
        @endforelse
    </div>
@endsection
