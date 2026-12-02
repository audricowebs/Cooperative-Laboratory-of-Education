@extends('layout.app')

@section('title', 'Kelompok Belajar')
@section('page-title', 'Kelompok Belajar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="cl-h2">Kelompok Belajar</h2>
        <div>
            <a href="{{ route('guru.kelompok.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
                <i class="fa-solid fa-plus"></i>Tambah
            </a>
        </div>
    </div>

    <div class="cl-grid">
        @forelse ($daftarKelompok as $kelompok)
            <div class="cl-task">
                <div class="cl-task-top">
                    <h3 class="cl-h-card">Kelompok {{ $kelompok->nomor }}</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('guru.kelompok.edit', $kelompok->id) }}" class="cl-btn cl-btn-sm">Edit</a>
                        {{-- hapus dengan konfirmasi; anggota kelompok ikut terhapus --}}
                        <form action="{{ route('guru.kelompok.destroy', $kelompok->id) }}" method="POST"
                            onsubmit="return confirm('Hapus Kelompok {{ $kelompok->nomor }}? Anggota kelompok juga akan terhapus.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cl-btn cl-btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
                <div class="cl-task-meta">
                    <span class="cl-tag">{{ $kelompok->mapel->nama_mapel ?? '-' }}</span>
                    <small>Tugas: {{ $kelompok->tugas->judul }}</small>
                    <small>{{ $kelompok->kelas->nama_kelas ?? '-' }}</small>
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
                Belum ada kelompok. Klik tombol <strong>Tambah</strong> untuk membuat kelompok pertama.
            </div>
        @endforelse
    </div>
@endsection
