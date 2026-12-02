@extends('layout.app')

@section('title', 'Tambah Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    {{-- pake enctype supaya bisa mengupload file (foto, video, dokumen) --}}
    <form action="{{ route('murid.karya.store') }}" method="POST" enctype="multipart/form-data"
        class="cl-panel cl-panel-form" novalidate>
        @csrf
        <div class="d-flex justify-content-start mb-2">
            <a href="{{ route('murid.karya.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
        </div>

        <h2 class="cl-h2 text-center mb-4">Tambahkan Karya</h2>

        <div class="mb-3">
            <label for="judul" class="cl-label">Judul Karya</label>
            <input type="text" name="judul" id="judul" class="cl-input @error('judul') is-invalid @enderror"
                value="{{ old('judul') }}" maxlength="255">
            @error('judul')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tautan" class="cl-label">Tautan Karya <span style="color: #777;">(opsional)</span></label>
            <input type="text" name="tautan" id="tautan" class="cl-input @error('tautan') is-invalid @enderror"
                placeholder="Link gdrive, canva, git, maupun website (diawali https://)" value="{{ old('tautan') }}">
            @error('tautan')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="berkas" class="cl-label">Berkas Karya <span style="color: #777;">(opsional)</span></label>
            <input type="file" name="berkas" id="berkas" class="cl-input @error('berkas') is-invalid @enderror">
            <small class="cl-k">Foto, video, atau dokumen (maksimal 20 MB).</small>
            @error('berkas')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="cl-label">Deskripsi Karya</label>
            <textarea name="deskripsi" id="deskripsi" rows="5"
                class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="cl-btn cl-btn-lg w-100">Kirim</button>
    </form>
@endsection
