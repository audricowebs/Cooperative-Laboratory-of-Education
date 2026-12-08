@extends('layout.app')

@section('title', 'Dokumen Unduhan')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Dokumen Unduhan</h2>
            <p class="cl-sub mb-0">
                Berkas di sini tampil di halaman publik <a href="{{ route('situs.dokumen') }}" target="_blank"
                    rel="noopener">/dokumen</a>. Judul dan deskripsi dokumen diatur di
                <span class="cl-v">config/sekolah.php</span>, jadi tidak bisa diubah dari halaman ini.
            </p>
        </div>
    </div>

    <div class="cl-form-wrap">
        @forelse ($dokumen as $item)
            <div class="cl-task mb-3">
                <div class="cl-task-top">
                    <h3 class="cl-h-card">
                        <i class="fa-solid fa-file-pdf me-2 cl-pintasan-iko i-amber"></i>
                        {{ $item['judul'] }}
                    </h3>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        @if ($item['ada'])
                            <a href="{{ asset('unduhan/' . $item['file']) }}" target="_blank" rel="noopener"
                                class="cl-btn cl-btn-sm cl-btn-gray">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka
                            </a>
                            <form action="{{ route('admin.dokumen.hapus', $item['slot']) }}" method="POST"
                                onsubmit="return confirm('Hapus berkas {{ $item['judul'] }}? Halaman publik akan menandainya belum tersedia.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                                    <i class="fa-solid fa-trash"></i>Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                @if ($item['deskripsi'])
                    <div class="cl-desc mb-2">{{ $item['deskripsi'] }}</div>
                @endif

                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="cl-tag"><i class="fa-solid fa-paperclip"></i>{{ $item['file'] }}</span>
                    @if ($item['ada'])
                        <span class="cl-tag">{{ $item['ukuran'] }}</span>
                        <span class="cl-tag">
                            <i class="fa-regular fa-clock"></i>Diunggah
                            {{ \Illuminate\Support\Carbon::createFromTimestamp($item['diubah'])->translatedFormat('d F Y') }}
                        </span>
                        <span class="cl-badge cl-badge-ok"><i class="fa-solid fa-circle-check"></i>Tersedia</span>
                    @else
                        <span class="cl-badge cl-badge-deadline"><i class="fa-solid fa-clock"></i>Belum tersedia</span>
                    @endif
                </div>

                <form action="{{ route('admin.dokumen.unggah', $item['slot']) }}" method="POST"
                    enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center mt-3">
                    @csrf
                    <label for="berkas-{{ $item['slot'] }}" class="visually-hidden">Berkas {{ $item['judul'] }}</label>
                    <input type="file" name="berkas" id="berkas-{{ $item['slot'] }}" class="cl-input"
                        style="max-width: 340px;" accept=".pdf,.doc,.docx,.xls,.xlsx" required>
                    <button type="submit" class="cl-btn cl-btn-blue cl-btn-md">
                        <i class="fa-solid fa-cloud-arrow-up"></i>{{ $item['ada'] ? 'Ganti Berkas' : 'Unggah Berkas' }}
                    </button>
                    @error('berkas')
                        <small class="cl-error d-block w-100">{{ $message }}</small>
                    @enderror
                </form>
            </div>
        @empty
            <div class="cl-empty">
                Belum ada dokumen di <strong>config/sekolah.php</strong>. Tambahkan entri pada kunci
                <strong>dokumen</strong> untuk menyiapkan daftar unduhan.
            </div>
        @endforelse

        <div class="cl-box mt-3">
            <i class="fa-solid fa-circle-info me-2"></i>
            Format yang diterima: PDF, DOC/DOCX, XLS/XLSX, maksimal 10 MB. Berkas lama otomatis diganti dengan nama
            yang sama, jadi tautan di halaman publik tetap berlaku.
        </div>
    </div>
@endsection
