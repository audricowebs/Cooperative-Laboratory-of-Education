@extends('layout.app')

@section('title', 'Tugas-Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="cl-h2">Daftar Tugas Yang Di Buat</h2>
        <a href="{{ route('guru.tugas.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Tambah
        </a>
    </div>

    <div class="cl-grid">
        @forelse ($daftarTugas as $tugas)
            <div class="cl-task">
                <div class="cl-task-top">
                    <a href="{{ route('guru.tugas.show', $tugas->id) }}" class="cl-h-card text-decoration-none">{{ $tugas->judul }}</a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('guru.tugas.edit', $tugas->id) }}" class="cl-btn cl-btn-sm">Edit</a>
                        {{-- hapus dengan konfirmasi; pengumpulan dan nilai tugas ini ikut terhapus --}}
                        <form action="{{ route('guru.tugas.destroy', $tugas->id) }}" method="POST"
                            onsubmit="return confirm('Hapus tugas ini? Kelompok, pengumpulan, dan nilai murid pada tugas ini juga akan terhapus dan tidak bisa dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cl-btn cl-btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
                <div class="cl-task-meta">
                    <span class="cl-tag">{{ $tugas->mapel->nama_mapel }}</span>
                    <span class="cl-tag">{{ $tugas->jenis }}</span>
                    <small>{{ $tugas->tenggat->translatedFormat('d M, H:i') }}</small>
                </div>
                <a href="{{ route('guru.tugas.show', $tugas->id) }}" class="cl-desc">
                    <div class="cl-clamp">{{ $tugas->deskripsi }}</div>
                </a>
                <div class="small mt-2" style="color: #777;">
                    @if ($tugas->tugasKelas->count() > 0)
                        {{ $tugas->tugasKelas->map(fn ($tugasKelas) => $tugasKelas->kelas->nama_kelas)->sort()->implode(', ') }}
                    @endif
                    @if ($tugas->tugasKelas->count() > 0 && $tugas->tugasMurid->count() > 0)
                        +
                    @endif
                    @if ($tugas->tugasMurid->count() > 0)
                        {{ $tugas->tugasMurid->count() }} murid perorangan
                    @endif
                </div>
            </div>
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">
                Belum ada tugas yang kamu buat. Klik tombol <strong>Tambah</strong> untuk membuat tugas pertama.
            </div>
        @endforelse
    </div>
@endsection
