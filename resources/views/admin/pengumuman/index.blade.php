@extends('layout.app')

@section('title', 'Pengumuman')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Pengumuman</h2>
            <p class="cl-sub mb-0">
                {{ $daftarPengumuman->count() ? 'Ada ' . $daftarPengumuman->count() . ' pengumuman.' : 'Belum ada pengumuman.' }}
                Pengumuman tampil di beranda guru &amp; murid (3 terbaru).
            </p>
        </div>
        <a href="{{ route('admin.pengumuman.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Buat Pengumuman
        </a>
    </div>

    <div class="cl-form-wrap">
        @forelse ($daftarPengumuman as $pengumuman)
            <div class="cl-task mb-3">
                <div class="cl-task-top">
                    <h3 class="cl-h-card"><i class="fa-solid fa-bullhorn me-2 cl-pintasan-iko i-amber"></i>{{ $pengumuman->judul }}</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.pengumuman.edit', $pengumuman->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                            <i class="fa-solid fa-pen"></i>Edit
                        </a>
                        {{-- pengumuman bebas dihapus karena tidak dipakai tabel lain --}}
                        <form action="{{ route('admin.pengumuman.destroy', $pengumuman->id) }}" method="POST"
                            onsubmit="return confirm('Hapus pengumuman ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                                <i class="fa-solid fa-trash"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
                <div class="cl-ket mb-2">{{ $pengumuman->created_at->translatedFormat('l, d F Y, H:i') }} · oleh {{ $pengumuman->admin->nama_lengkap }}</div>
                <div class="cl-desc">{!! nl2br(e($pengumuman->isi)) !!}</div>
            </div>
        @empty
            <div class="cl-empty">
                Belum ada pengumuman. Klik tombol <strong>Buat Pengumuman</strong> untuk menulis yang pertama.
            </div>
        @endforelse
    </div>
@endsection
