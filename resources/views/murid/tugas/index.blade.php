@extends('layout.app')

@section('title', 'Tugas-Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Daftar Tugas</h2>
            <p class="cl-sub mb-0">
                {{ $daftarTugas->count() ? 'Ada ' . $daftarTugas->count() . ' tugas untukmu.' : 'Belum ada tugas untukmu.' }}
                Klik kartunya untuk membuka atau mengumpulkan.
            </p>
        </div>
    </div>

    {{-- Filter berdasarkan mata pelajaran --}}
    <div class="cl-pills mb-4">
        <a href="{{ route('murid.tugas.index') }}" class="cl-pill {{ $mapelId > 0 ? '' : 'active' }}">
            <i class="fa-solid fa-border-all"></i>Semua
        </a>
        @foreach ($daftarMapel as $mapel)
            <a href="{{ route('murid.tugas.index', ['mapel' => $mapel->id]) }}"
                class="cl-pill {{ $mapelId == $mapel->id ? 'active' : '' }}">{{ $mapel->nama_mapel }}</a>
        @endforeach
    </div>

    <div class="cl-grid">
        @forelse ($daftarTugas as $tugas)
            @php $p = $pengumpulan->get($tugas->id); @endphp
            {{-- belum dikumpulkan -> form kumpul tugas, sudah dikumpulkan -> detail tugas --}}
            <a href="{{ $p ? route('murid.tugas.show', $tugas->id) : route('murid.pengumpulan.create', $tugas->id) }}" class="cl-task">
                <div class="cl-task-top">
                    <h3 class="cl-h-card">{{ $tugas->judul }}</h3>

                    @if ($p && $p->status == 'Selesai')
                        <span class="cl-badge cl-badge-ok">
                            @if ($p->nilai !== null)
                                <i class="fa-solid fa-star"></i>{{ (float) $p->nilai }}
                            @else
                                <i class="fa-solid fa-check"></i>Selesai
                            @endif
                        </span>
                    @elseif ($p && $p->status == 'Terlambat')
                        <span class="cl-badge cl-badge-late">
                            @if ($p->nilai !== null)
                                <i class="fa-solid fa-star"></i>{{ (float) $p->nilai }}
                            @else
                                <i class="fa-solid fa-clock"></i>Terlambat
                            @endif
                        </span>
                    @elseif (! $p && now()->gt($tugas->tenggat))
                        <span class="cl-badge cl-badge-late"><i class="fa-solid fa-clock"></i>Lewat tenggat</span>
                    @else
                        <span class="cl-badge cl-badge-deadline">
                            <i class="fa-regular fa-calendar"></i>Tenggat {{ $tugas->tenggat->translatedFormat('d M, H:i') }}
                        </span>
                    @endif
                </div>
                <div class="cl-task-meta">
                    <span class="cl-tag cl-tag-mapel">{{ $tugas->mapel->nama_mapel }}</span>
                    <span class="cl-tag {{ $tugas->jenis == 'Kelompok' ? 'cl-tag-kelompok' : 'cl-tag-individu' }}">{{ $tugas->jenis }}</span>
                </div>
                <div class="cl-desc">
                    <div class="cl-clamp">{{ $tugas->deskripsi }}</div>
                </div>
                <div class="cl-card-footer">
                    <span class="cl-byline"><i class="fa-solid fa-user"></i>{{ $tugas->guru->nama_lengkap }}</span>
                    <span class="cl-btn cl-btn-sm ms-auto {{ $p ? 'cl-btn-gray' : 'cl-btn-blue' }}">
                        {{ $p ? 'Lihat Pengumpulan' : 'Kumpulkan Tugas' }}<i class="fa-solid fa-arrow-right"></i>
                    </span>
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
