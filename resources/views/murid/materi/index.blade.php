@extends('layout.app')

@section('title', 'Bank Materi')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('murid.tugas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <span class="cl-tag"><i class="fa-solid fa-folder-open"></i>Bank Materi</span>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Bahan Ajar dari Guru</div>
        <h1 class="cl-heading">Bank Materi</h1>
        <p class="cl-ket mt-2 mb-0">Materi pelajaran dari semua mapel di jadwal kelasmu, dikumpulkan per mata pelajaran.</p>
    </div>

    @forelse ($materiPerMapel as $namaMapel => $daftarMateri)
        <div class="cl-panel p-0 overflow-hidden mb-4">
            <div class="d-flex justify-content-between align-items-center" style="padding: 14px 20px; border-bottom: 1px solid var(--cl-line);">
                <h2 class="cl-h2" style="font-size: 16px;"><i class="fa-solid fa-book-open me-2 cl-pintasan-iko"></i>{{ $namaMapel }}</h2>
                <span class="cl-tag">{{ $daftarMateri->count() }} materi</span>
            </div>
            <div style="padding: 14px 20px;">
                @foreach ($daftarMateri as $materi)
                    <div class="cl-pengumuman">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div style="min-width: 0;">
                                <strong>{{ $materi->judul }}</strong>
                                <div class="cl-ket mt-1">
                                    <i class="fa-solid fa-chalkboard-user"></i> {{ $materi->guru->nama_lengkap }}
                                    · <i class="fa-regular fa-calendar"></i> {{ $materi->created_at->translatedFormat('d M Y') }}
                                </div>
                                @if ($materi->deskripsi)
                                    <div class="cl-desc mt-1">{{ $materi->deskripsi }}</div>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('murid.materi.show', $materi->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                                    <i class="fa-regular fa-comments"></i>Diskusi ({{ $materi->komentars_count ?? 0 }})
                                </a>
                                @if ($materi->berkas)
                                    <a href="{{ $materi->berkasUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-gray">
                                        <i class="fa-solid fa-file-arrow-down"></i>Buka Berkas
                                    </a>
                                @endif
                                @if ($materi->tautan)
                                    <a href="{{ $materi->tautan }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-blue">
                                        <i class="fa-solid fa-link"></i>Tautan
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="cl-panel">
            <div class="cl-empty">
                <i class="fa-solid fa-folder-open cl-empty-ico"></i>
                <h3 class="cl-h2">Belum ada materi</h3>
                <p class="cl-ket mb-0">Materi dari guru-guru mapel di jadwal kelasmu akan muncul di sini.</p>
            </div>
        </div>
    @endforelse
@endsection
