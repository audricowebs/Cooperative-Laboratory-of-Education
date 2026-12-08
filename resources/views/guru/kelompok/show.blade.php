@extends('layout.app')

@section('title', 'Detail Kelompok ' . $kelompok->nomor)
@section('page-title', 'Kelompok Belajar')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('guru.kelompok.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.tugas.show', $kelompok->tugas_id) }}" class="cl-btn cl-btn-gray">
                <i class="fa-solid fa-clipboard-list"></i>Lihat Tugas
            </a>
            <a href="{{ route('guru.kelompok.edit', $kelompok->id) }}" class="cl-btn cl-btn-blue">
                <i class="fa-solid fa-pen"></i>Edit Kelompok
            </a>
        </div>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Pantauan Kontribusi Kelompok</div>
        <h1 class="cl-heading">Kelompok {{ $kelompok->nomor }} — {{ $kelompok->tugas->judul }}</h1>
        <div class="cl-task-meta mt-3 mb-0">
            <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-book-open"></i>{{ $kelompok->mapel->nama_mapel ?? '-' }}</span>
            <span class="cl-tag"><i class="fa-solid fa-location-dot"></i>{{ $kelompok->kelas->nama_kelas ?? '-' }}</span>
            <span class="cl-tag"><i class="fa-solid fa-users"></i>{{ $kelompok->anggotaKelompok->count() }} Anggota</span>
            @if ($pengumpulanKelompok)
                <span class="cl-badge cl-badge-ok">
                    <i class="fa-solid fa-circle-check me-1"></i>Dikumpulkan {{ $pengumpulanKelompok->waktu_kumpul->translatedFormat('d M Y, H:i') }}
                </span>
            @else
                <span class="cl-badge cl-badge-wait">
                    <i class="fa-regular fa-clock me-1"></i>Belum Mengumpulkan Tugas
                </span>
            @endif
        </div>
    </div>

    {{-- Statistik ringkas: jumlah anggota & rasio penyelesaian sub-tugas --}}
    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="cl-info-card">
                <span class="ic-ico"><i class="fa-solid fa-users"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Jumlah Anggota</div>
                    <div class="cl-v">{{ $kelompok->anggotaKelompok->count() }} murid</div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="cl-info-card">
                <span class="ic-ico i-green"><i class="fa-solid fa-list-check"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Rasio Penyelesaian Sub-Tugas</div>
                    <div class="cl-v">
                        @if ($rasioSubTugas['total'] > 0)
                            {{ $rasioSubTugas['selesai'] }} / {{ $rasioSubTugas['total'] }} ({{ $rasioSubTugas['persen'] }}%)
                        @else
                            Belum ada sub-tugas
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($kelompok->deskripsi)
        <div class="cl-panel mb-4">
            <h2 class="cl-h2 mb-2">Deskripsi Kelompok</h2>
            <div class="cl-desc">{!! nl2br(e($kelompok->deskripsi)) !!}</div>
        </div>
    @endif

    {{-- Tabel kontribusi per anggota untuk mendeteksi free-rider --}}
    <div class="cl-panel mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="cl-h2 mb-1">Kontribusi Real-Time Per Anggota</h2>
                <p class="cl-sub mb-0">Perbandingan penyelesaian sub-tugas tiap anggota kelompok.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Sub-Tugas Selesai</th>
                        <th>Rasio Penyelesaian</th>
                        <th>Indikator</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kontribusiAnggota as $baris)
                        @php
                            $rendahSub = $baris['sub_total'] > 0 && ($baris['sub_persen'] ?? 0) === 0;
                            $tanpaTugas = $baris['sub_total'] === 0 && $rasioSubTugas['total'] > 0;
                        @endphp
                        <tr>
                            <td>
                                <div class="cl-orang">
                                    @include('karya._avatar', ['orang' => $baris['user']])
                                    <div>
                                        <div class="cl-orang-nama">{{ $baris['user']->nama_lengkap }}</div>
                                        <div class="cl-ket">{{ $baris['user']->rayon ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <strong>{{ $baris['sub_selesai'] }}</strong> / {{ $baris['sub_total'] }} tugas
                            </td>
                            <td style="min-width: 160px;">
                                @if ($baris['sub_persen'] !== null)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 8px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width: {{ $baris['sub_persen'] }}%;"
                                                aria-valuenow="{{ $baris['sub_persen'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <span class="cl-ket text-nowrap">{{ $baris['sub_persen'] }}%</span>
                                    </div>
                                @else
                                    <span class="cl-ket">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if ($rendahSub || $tanpaTugas)
                                    <span class="cl-badge cl-badge-late" title="Periksa kontribusi anggota ini">
                                        <i class="fa-solid fa-triangle-exclamation"></i>Perlu Perhatian
                                    </span>
                                @elseif ($baris['sub_total'] > 0)
                                    <span class="cl-badge cl-badge-ok">
                                        <i class="fa-solid fa-circle-check"></i>Aktif
                                    </span>
                                @else
                                    <span class="cl-badge cl-badge-deadline">Belum Mulai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="cl-tabel-kosong">Belum ada anggota di kelompok ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar lengkap sub-tugas kelompok --}}
    <div class="cl-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="cl-h2 mb-0">Daftar Sub-Tugas (Mini Task Board)</h2>
            <span class="cl-tag">{{ $kelompok->subTugas->count() }} sub-tugas</span>
        </div>

        @if ($kelompok->subTugas->isEmpty())
            <div class="cl-belum">
                <i class="fa-solid fa-list-check"></i>
                <span>Kelompok ini belum membuat sub-tugas pada papan kerjanya.</span>
            </div>
        @else
            <div class="table-responsive">
                <table class="cl-table cl-table-padat">
                    <thead>
                        <tr>
                            <th>Judul Sub-Tugas</th>
                            <th>Penanggung Jawab</th>
                            <th>Status</th>
                            <th>Tenggat Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kelompok->subTugas->sortBy('status') as $sub)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $sub->judul }}</div>
                                    @if ($sub->deskripsi)
                                        <div class="cl-ket">{{ $sub->deskripsi }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="cl-orang">
                                        @include('karya._avatar', ['orang' => $sub->penerima])
                                        <span class="cl-orang-nama">{{ $sub->penerima->nama_lengkap ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if ($sub->status === 'done')
                                        <span class="cl-badge cl-badge-ok">Selesai</span>
                                    @elseif ($sub->status === 'in_progress')
                                        <span class="cl-badge cl-badge-wait">In Progress</span>
                                    @else
                                        <span class="cl-badge cl-badge-deadline">To Do</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    {{ $sub->tenggat_waktu ? $sub->tenggat_waktu->translatedFormat('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
