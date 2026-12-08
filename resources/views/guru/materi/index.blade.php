@extends('layout.app')

@section('title', 'Bank Materi')
@section('page-title', 'Bank Materi')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Bank Materi</h2>
            <p class="cl-sub mb-0">Bahan ajar yang kamu unggah. Murid melihat materi sesuai mapel di jadwal kelasnya.</p>
        </div>
        <a href="{{ route('guru.materi.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Tambah Materi
        </a>
    </div>

    <div class="cl-grid">
        @forelse ($daftarMateri as $materi)
            <div class="cl-task">
                <div class="cl-task-top">
                    <span class="cl-h-card">{{ $materi->judul }}</span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('guru.materi.edit', $materi->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">Edit</a>
                        <form action="{{ route('guru.materi.destroy', $materi->id) }}" method="POST"
                            onsubmit="return confirm('Hapus materi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">Hapus</button>
                        </form>
                    </div>
                </div>
                <div class="cl-task-meta">
                    <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-book-open"></i>{{ $materi->mapel->nama_mapel }}</span>
                    <span class="cl-badge cl-badge-deadline"><i class="fa-regular fa-calendar me-1"></i>{{ $materi->created_at->translatedFormat('d M Y') }}</span>
                </div>
                @if ($materi->deskripsi)
                    <div class="cl-box mb-3" style="border: 0;">
                        <div class="cl-clamp">{{ $materi->deskripsi }}</div>
                    </div>
                @endif
                <div class="cl-card-footer">
                    <a href="{{ route('guru.materi.show', $materi->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                        <i class="fa-regular fa-comments"></i>Diskusi ({{ $materi->komentars_count ?? 0 }})
                    </a>
                    @if ($materi->berkas)
                        <a href="{{ $materi->berkasUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-gray">
                            <i class="fa-solid fa-file-arrow-down"></i>Berkas
                        </a>
                    @endif
                    @if ($materi->tautan)
                        <a href="{{ $materi->tautan }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-blue">
                            <i class="fa-solid fa-link"></i>Tautan
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">
                Belum ada materi. Klik tombol <strong>Tambah Materi</strong> untuk mengunggah bahan ajar pertama.
            </div>
        @endforelse
    </div>
@endsection
