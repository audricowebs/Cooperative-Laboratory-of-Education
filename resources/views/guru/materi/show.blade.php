@extends('layout.app')

@section('title', $materi->judul)
@section('page-title', 'Bank Materi')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('guru.materi.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <a href="{{ route('guru.materi.edit', $materi->id) }}" class="cl-btn cl-btn-gray">
            <i class="fa-solid fa-pen"></i>Edit Materi
        </a>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Detail Materi</div>
        <h1 class="cl-heading">{{ $materi->judul }}</h1>
        <div class="cl-task-meta mt-3 mb-0">
            <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-book-open"></i>{{ $materi->mapel->nama_mapel }}</span>
            <span class="cl-tag"><i class="fa-solid fa-chalkboard-user"></i>{{ $materi->guru->nama_lengkap }}</span>
            <span class="cl-badge cl-badge-deadline"><i class="fa-regular fa-calendar me-1"></i>{{ $materi->created_at->translatedFormat('d M Y') }}</span>
        </div>
    </div>

    <div class="cl-panel mb-4">
        <h2 class="cl-h2 mb-3">Ringkasan &amp; Bahan Ajar</h2>
        @if ($materi->deskripsi)
            <div class="cl-desc mb-3">{!! nl2br(e($materi->deskripsi)) !!}</div>
        @endif
        <div class="d-flex flex-wrap gap-2">
            @if ($materi->berkas)
                <a href="{{ $materi->berkasUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-gray cl-btn-md">
                    <i class="fa-solid fa-file-arrow-down"></i>Unduh / Buka Berkas
                </a>
            @endif
            @if ($materi->tautan)
                <a href="{{ $materi->tautan }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-blue cl-btn-md">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka Tautan Materi
                </a>
            @endif
        </div>
    </div>

    @include('komentar._diskusi', ['model' => $materi, 'jenis' => 'materi'])
@endsection
