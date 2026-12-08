@extends('layout.app')

@section('title', 'Mata Pelajaran')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Mata Pelajaran</h2>
            <p class="cl-sub mb-0">
                {{ $daftarMapel->count() ? 'Ada ' . $daftarMapel->count() . ' mata pelajaran.' : 'Belum ada mata pelajaran.' }}
                Mapel yang masih dipakai guru, tugas, atau jadwal tidak bisa dihapus.
            </p>
        </div>
        <a href="{{ route('admin.mapel.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Tambah Mapel
        </a>
    </div>

    <div class="cl-grid">
        @forelse ($daftarMapel as $mapel)
            <div class="cl-task">
                <div class="cl-task-top">
                    <h3 class="cl-h-card"><i class="fa-solid fa-book me-2 cl-pintasan-iko"></i>{{ $mapel->nama_mapel }}</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.mapel.edit', $mapel->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                            <i class="fa-solid fa-pen"></i>Edit
                        </a>
                        {{-- hapus diblokir lewat controller kalau mapel masih dipakai --}}
                        <form action="{{ route('admin.mapel.destroy', $mapel->id) }}" method="POST"
                            onsubmit="return confirm('Hapus mata pelajaran {{ $mapel->nama_mapel }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                                <i class="fa-solid fa-trash"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
                <div class="cl-task-meta">
                    <span class="cl-tag"><i class="fa-solid fa-chalkboard-user"></i>{{ $mapel->guru_count }} guru</span>
                    <span class="cl-tag"><i class="fa-solid fa-calendar-days"></i>{{ $mapel->jadwal_count }} jadwal</span>
                    <span class="cl-tag"><i class="fa-solid fa-clipboard-list"></i>{{ $mapel->tugas_count }} tugas</span>
                </div>
            </div>
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">
                Belum ada mata pelajaran. Klik tombol <strong>Tambah Mapel</strong> untuk membuat yang pertama.
            </div>
        @endforelse
    </div>
@endsection
