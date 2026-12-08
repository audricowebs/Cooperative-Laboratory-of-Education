@extends('layout.app')

@section('title', 'Tugas-Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="cl-h2">Daftar Tugas yang Dibuat</h2>
            <p class="cl-sub mb-0">Kelola tugas milikmu di sini.</p>
        </div>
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
                        {{-- salin: buat duplikat tugas dengan penerima yang sama --}}
                        <form action="{{ route('guru.tugas.salin', $tugas->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-gray" title="Buat salinan tugas ini">
                                <i class="fa-solid fa-copy"></i>Salin
                            </button>
                        </form>
                        <a href="{{ route('guru.tugas.edit', $tugas->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">Edit</a>
                        {{-- hapus dengan konfirmasi; pengumpulan dan nilai tugas ini ikut terhapus --}}
                        <form action="{{ route('guru.tugas.destroy', $tugas->id) }}" method="POST"
                            onsubmit="return confirm('Hapus tugas ini? Kelompok, pengumpulan, dan nilai murid pada tugas ini juga akan terhapus dan tidak bisa dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">Hapus</button>
                        </form>
                    </div>
                </div>
                <div class="cl-task-meta">
                    <span class="cl-tag cl-tag-mapel">{{ $tugas->mapel->nama_mapel }}</span>
                    <span class="cl-tag {{ $tugas->jenis == 'Kelompok' ? 'cl-tag-kelompok' : 'cl-tag-individu' }}">{{ $tugas->jenis }}</span>
                    <span class="cl-badge cl-badge-deadline"><i class="fa-regular fa-calendar me-1"></i>{{ $tugas->tenggat->translatedFormat('d M, H:i') }}</span>
                </div>
                <div class="cl-box mb-3" style="border: 0;">
                    <div class="cl-clamp">{{ $tugas->deskripsi }}</div>
                </div>
                <div class="cl-card-footer">
                    @if ($tugas->tugasKelas->count() > 0)
                        @foreach ($tugas->tugasKelas->map(fn ($tugasKelas) => $tugasKelas->kelas->nama_kelas)->sort() as $namaKelas)
                            <span class="cl-tag" style="padding: 4px 9px; font-size: 10.5px;">{{ $namaKelas }}</span>
                        @endforeach
                    @endif
                    @if ($tugas->tugasMurid->count() > 0)
                        <span class="cl-tag" style="padding: 4px 9px; font-size: 10.5px; background: var(--cl-amber-soft); color: var(--cl-amber-dark); border-color: var(--cl-amber-border);">
                            + {{ $tugas->tugasMurid->count() }} murid perorangan
                        </span>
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
