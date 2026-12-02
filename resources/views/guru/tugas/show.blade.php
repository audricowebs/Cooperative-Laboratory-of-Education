@extends('layout.app')

@section('title', 'Detail Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="cl-panel cl-panel-detail">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('guru.tugas.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
            <a href="{{ route('guru.tugas.edit', $tugas->id) }}" class="cl-btn cl-btn-sm">Edit</a>
        </div>

        <h2 class="cl-h2 mb-1">{{ $tugas->judul }}</h2>
        <div class="cl-task-meta">
            <span class="cl-tag">{{ $tugas->mapel->nama_mapel }}</span>
            <span class="cl-tag">{{ $tugas->jenis }}</span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="cl-k">Dibuat oleh</div>
                <div class="cl-v">{{ $tugas->guru->nama_lengkap }}</div>
            </div>
            <div class="col-md-6">
                <div class="cl-k">Tenggat Waktu</div>
                <div class="cl-v">{{ $tugas->tenggat->translatedFormat('l, d F Y, H:i') }}</div>
            </div>
            <div class="col-md-6">
                <div class="cl-k">Kelas</div>
                <div class="cl-v">
                    @forelse ($tugas->tugasKelas->map(fn ($tugasKelas) => $tugasKelas->kelas->nama_kelas)->sort() as $namaKelas)
                        <span class="cl-tag" style="background: #8a8a8a;">{{ $namaKelas }}</span>
                    @empty
                        -
                    @endforelse
                </div>
            </div>
            <div class="col-md-6">
                <div class="cl-k">Murid Perorangan</div>
                <div class="cl-v">
                    @forelse ($tugas->tugasMurid as $tugasMurid)
                        <div>{{ $tugasMurid->user->nama_lengkap }} <span class="cl-k">({{ $tugasMurid->user->kelas->nama_kelas ?? 'Tanpa kelas' }})</span></div>
                    @empty
                        -
                    @endforelse
                </div>
            </div>
            <div class="col-md-6">
                <div class="cl-k">Jumlah Pengumpulan</div>
                <div class="cl-v">{{ $jumlahPengumpulan }}</div>
            </div>
        </div>

        <label class="cl-label">Deskripsi Tugas</label>
        <div class="cl-desc">{!! nl2br(e($tugas->deskripsi)) !!}</div>
    </div>
@endsection
