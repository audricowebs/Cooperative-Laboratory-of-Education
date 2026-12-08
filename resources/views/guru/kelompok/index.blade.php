@extends('layout.app')

@section('title', 'Kelompok Belajar')
@section('page-title', 'Kelompok Belajar')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Kelompok Belajar</h2>
            <p class="cl-sub mb-0">
                {{ $daftarKelompok->count() ? 'Ada ' . $daftarKelompok->count() . ' kelompok.' : 'Belum ada kelompok.' }}
                Kelompok bisa dibuat dengan memilih anggota sendiri atau diacak sistem.
            </p>
        </div>
        <a href="{{ route('guru.kelompok.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Tambah
        </a>
    </div>

    <div class="cl-grid">
        @forelse ($daftarKelompok as $kelompok)
            @include('kelompok._kartu', ['bisaKelola' => true])
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">
                Belum ada kelompok. Klik tombol <strong>Tambah</strong> untuk membuat kelompok pertama.
            </div>
        @endforelse
    </div>
@endsection
