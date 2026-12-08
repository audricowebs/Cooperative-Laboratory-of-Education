@extends('layout.app')

@section('title', 'Kelompok Belajar')
@section('page-title', 'Kelompok Belajar')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Kelompok Belajar</h2>
            <p class="cl-sub mb-0">{{ $daftarKelompok->count() ? 'Ada ' . $daftarKelompok->count() . ' kelompok.' : 'Belum ada kelompok.' }}</p>
        </div>
    </div>

    {{-- filter berdasarkan mata pelajaran --}}
    <div class="cl-pills mb-4">
        <a href="{{ route('murid.kelompok.index') }}" class="cl-pill {{ $mapelId > 0 ? '' : 'active' }}">
            <i class="fa-solid fa-border-all"></i>Semua
        </a>
        @foreach ($daftarMapel as $mapel)
            <a href="{{ route('murid.kelompok.index', ['mapel' => $mapel->id]) }}"
                class="cl-pill {{ $mapelId == $mapel->id ? 'active' : '' }}">{{ $mapel->nama_mapel }}</a>
        @endforeach
    </div>

    <div class="cl-grid">
        @forelse ($daftarKelompok as $kelompok)
            @include('kelompok._kartu', ['bisaKelola' => false])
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
