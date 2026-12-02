@extends('layout.app')

@section('title', 'Kumpul Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    {{-- pake enctype supaya bisa mengupload file (foto, video, dokumen) --}}
    <form action="{{ route('murid.pengumpulan.store', $tugas->id) }}" method="POST" enctype="multipart/form-data"
        class="cl-panel cl-panel-form" novalidate>
        @csrf

        <div class="d-flex justify-content-between align-items-start gap-2">
            <a href="{{ route('murid.tugas.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
            <h2 class="cl-h2 text-center flex-grow-1 pt-1">{{ $tugas->judul }}</h2>
            <span style="width: 84px;"></span>
        </div>

        {{-- Info tugas --}}
        <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
            <div class="cl-task-meta mb-0">
                <span class="cl-tag">{{ $tugas->mapel->nama_mapel }}</span>
                <span class="cl-tag">{{ $tugas->jenis }}</span>
            </div>
            <strong class="cl-date">{{ $tugas->tenggat->format('j/n/Y') }}</strong>
        </div>
        <div class="cl-k mb-2">Guru: {{ $tugas->guru->nama_lengkap }} | Tenggat: {{ $tugas->tenggat->translatedFormat('l, d F Y, H:i') }}</div>
        <div class="cl-desc mb-4">{!! nl2br(e($tugas->deskripsi)) !!}</div>

        <h2 class="cl-h2 text-center mb-3">Pengumpulan</h2>

        <div class="mb-3">
            <label for="link_tugas" class="cl-label">Link Tugas</label>
            <input type="text" name="link_tugas" id="link_tugas" class="cl-input @error('link_tugas') is-invalid @enderror"
                placeholder="Paste link gdrive, canva, dll (diawali https://)" value="{{ old('link_tugas') }}">
            @error('link_tugas')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="berkas" class="cl-label">Berkas Tugas</label>
            <input type="file" name="berkas" id="berkas" class="cl-input @error('berkas') is-invalid @enderror">
            <small class="cl-k">Foto, video, atau dokumen (maksimal 20 MB).</small>
            @error('berkas')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label for="catatan_siswa" class="cl-label">Catatan untuk guru <span style="color: #777;">(opsional)</span></label>
            <textarea name="catatan_siswa" id="catatan_siswa" rows="3"
                class="cl-input @error('catatan_siswa') is-invalid @enderror">{{ old('catatan_siswa') }}</textarea>
            @error('catatan_siswa')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="text-center">
            <button type="submit" class="cl-btn cl-btn-lg">Kumpulkan</button>
        </div>
    </form>
@endsection
