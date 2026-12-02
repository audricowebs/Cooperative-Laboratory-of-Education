@extends('layout.app')

@section('title', 'Tugas-Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    {{-- Filter berdasarkan mata pelajaran --}}
    <div class="cl-pills mb-4">
        <a href="{{ route('murid.tugas.index') }}" class="cl-pill {{ $mapelId > 0 ? '' : 'active' }}">Semua</a>
        @foreach ($daftarMapel as $mapel)
            <a href="{{ route('murid.tugas.index', ['mapel' => $mapel->id]) }}"
                class="cl-pill {{ $mapelId == $mapel->id ? 'active' : '' }}">{{ $mapel->nama_mapel }}</a>
        @endforeach
    </div>

    <h2 class="cl-h2 mb-3">Daftar Tugas :</h2>

    <div class="cl-grid">
        @forelse ($daftarTugas as $tugas)
            @php $p = $pengumpulan->get($tugas->id); @endphp
            {{-- belum dikumpulkan -> form kumpul tugas, sudah dikumpulkan -> detail tugas --}}
            <a href="{{ $p ? route('murid.tugas.show', $tugas->id) : route('murid.pengumpulan.create', $tugas->id) }}" class="cl-task">
                <div class="cl-task-top">
                    <h3 class="cl-h-card">{{ $tugas->judul }}</h3>

                    @if ($p && $p->status == 'Selesai')
                        <span class="cl-badge cl-badge-ok">
                            <i class="fa-solid fa-check"></i>{{ $p->nilai !== null ? (float) $p->nilai : 'Selesai' }}
                        </span>
                    @elseif ($p && $p->status == 'Terlambat')
                        <span class="cl-badge cl-badge-late">
                            <i class="fa-solid fa-xmark"></i>{{ $p->nilai !== null ? (float) $p->nilai : 'Terlambat' }}
                        </span>
                    @else
                        <small class="text-nowrap" style="color: #777;">
                            <i class="fa-regular fa-clock me-1"></i>{{ $tugas->tenggat->translatedFormat('d M, H:i') }}
                        </small>
                    @endif
                </div>
                <div class="cl-task-meta">
                    <span class="cl-tag">{{ $tugas->mapel->nama_mapel }}</span>
                    <span class="cl-tag">{{ $tugas->jenis }}</span>
                    <small>Guru: {{ $tugas->guru->nama_lengkap }}</small>
                </div>
                <div class="cl-desc">
                    <div class="cl-clamp">{{ $tugas->deskripsi }}</div>
                </div>
            </a>
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">
                @if ($mapelId > 0)
                    Belum ada tugas untuk mata pelajaran ini.
                @else
                    Belum ada tugas untukmu.
                @endif
            </div>
        @endforelse
    </div>
@endsection
