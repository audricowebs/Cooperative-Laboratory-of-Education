@extends('layout.app')

@section('title', 'Task Board Kelompok ' . $kelompok->nomor)
@section('page-title', 'Kelompok Belajar')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('murid.kelompok.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <a href="{{ route('murid.tugas.show', $kelompok->tugas_id) }}" class="cl-btn cl-btn-blue">
            <i class="fa-solid fa-clipboard-list"></i>Lihat Detail Tugas
        </a>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Mini Task Board Kelompok</div>
        <h1 class="cl-heading">Kelompok {{ $kelompok->nomor }} — {{ $kelompok->tugas->judul }}</h1>
        <div class="cl-task-meta mt-3 mb-0">
            <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-book-open"></i>{{ $kelompok->mapel->nama_mapel ?? '-' }}</span>
            <span class="cl-tag"><i class="fa-solid fa-location-dot"></i>{{ $kelompok->kelas->nama_kelas ?? '-' }}</span>
            <span class="cl-tag cl-tag-hijau">
                <i class="fa-solid fa-list-check"></i>
                @if ($rasioSubTugas['total'] > 0)
                    {{ $rasioSubTugas['selesai'] }}/{{ $rasioSubTugas['total'] }} Selesai ({{ $rasioSubTugas['persen'] }}%)
                @else
                    0 Sub-Tugas
                @endif
            </span>
            @if ($sudahKumpul)
                <span class="cl-badge cl-badge-ok"><i class="fa-solid fa-circle-check me-1"></i>Tugas Kelompok Sudah Dikumpulkan</span>
            @else
                <span class="cl-badge cl-badge-wait"><i class="fa-regular fa-clock me-1"></i>Tugas Kelompok Belum Dikumpulkan</span>
            @endif
        </div>
    </div>

    {{-- Daftar anggota kelompok --}}
    <div class="cl-panel mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h2 class="cl-h2 mb-0">Anggota Kelompok ({{ $kelompok->anggotaKelompok->count() }})</h2>
            <span class="cl-ket">Setiap anggota dapat menambah sub-tugas &amp; memperbarui progres kerja.</span>
        </div>
        <div class="d-flex flex-wrap gap-3">
            @foreach ($kelompok->anggotaKelompok as $anggota)
                <div class="cl-orang px-3 py-2 rounded-pill" style="background: var(--cl-surface-subtle); border: 1px solid var(--cl-line);">
                    @include('karya._avatar', ['orang' => $anggota->user])
                    <span class="cl-orang-nama">
                        {{ $anggota->user->nama_lengkap }}
                        @if ((int) $anggota->user_id === (int) Auth::id())
                            <span class="cl-ket fw-semibold" style="color: var(--cl-blue);">(Kamu)</span>
                        @endif
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Mini Task Board Kelompok (lebar penuh agar 3 kolom Kanban lega & tidak overflow) --}}
    @php
        $bukaFormSubTugas = $errors->hasAny(['judul', 'ditugaskan_ke', 'tenggat_waktu', 'deskripsi'])
            || $kelompok->subTugas->isEmpty();
        $kolomBoard = [
            'todo' => ['judul' => 'To Do', 'ikon' => 'fa-circle', 'badge' => 'cl-badge-deadline'],
            'in_progress' => ['judul' => 'In Progress', 'ikon' => 'fa-spinner', 'badge' => 'cl-badge-wait'],
            'done' => ['judul' => 'Selesai', 'ikon' => 'fa-circle-check', 'badge' => 'cl-badge-ok'],
        ];
    @endphp

    <div class="cl-panel mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="cl-h2 mb-1">Mini Task Board Kelompok</h2>
                <p class="cl-sub mb-0">Pecah tugas kelompok menjadi bagian kecil dan ubah statusnya langsung di kartu tugas.</p>
            </div>
            <button type="button" class="cl-btn cl-btn-blue cl-btn-sm" data-bs-toggle="collapse"
                data-bs-target="#panelTambahSubTugas" aria-expanded="{{ $bukaFormSubTugas ? 'true' : 'false' }}">
                <i class="fa-solid fa-plus"></i>Tambah Sub-Tugas
            </button>
        </div>

        <div class="collapse {{ $bukaFormSubTugas ? 'show' : '' }} mb-4" id="panelTambahSubTugas">
            <form action="{{ route('murid.kelompok.subtugas.store', $kelompok->id) }}" method="POST"
                class="cl-box p-3 p-md-4" novalidate>
                @csrf
                <div class="cl-k mb-3"><i class="fa-solid fa-plus me-1"></i>Buat Sub-Tugas Baru</div>

                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="judul" class="cl-label">Judul Sub-Tugas</label>
                        <input type="text" name="judul" id="judul" maxlength="255"
                            class="cl-input @error('judul') is-invalid @enderror" value="{{ old('judul') }}"
                            placeholder="Contoh: Desain halaman beranda" required>
                        @error('judul')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="ditugaskan_ke" class="cl-label">Ditugaskan Ke</label>
                        <select name="ditugaskan_ke" id="ditugaskan_ke" class="cl-input @error('ditugaskan_ke') is-invalid @enderror" required>
                            <option value="">Pilih Anggota...</option>
                            @foreach ($kelompok->anggotaKelompok as $anggota)
                                <option value="{{ $anggota->user_id }}" {{ old('ditugaskan_ke') == $anggota->user_id ? 'selected' : '' }}>
                                    {{ $anggota->user->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        @error('ditugaskan_ke')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="tenggat_waktu" class="cl-label">Tenggat Waktu <small>opsional</small></label>
                        <input type="datetime-local" name="tenggat_waktu" id="tenggat_waktu"
                            class="cl-input @error('tenggat_waktu') is-invalid @enderror" value="{{ old('tenggat_waktu') }}">
                        @error('tenggat_waktu')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="cl-label">Deskripsi <small>opsional</small></label>
                        <textarea name="deskripsi" id="deskripsi" rows="2"
                            class="cl-input @error('deskripsi') is-invalid @enderror"
                            placeholder="Detail pekerjaan yang harus diselesaikan.">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="cl-btn cl-btn-gray cl-btn-sm" data-bs-toggle="collapse" data-bs-target="#panelTambahSubTugas">
                        Tutup
                    </button>
                    <button type="submit" class="cl-btn cl-btn-blue cl-btn-sm">
                        <i class="fa-solid fa-plus"></i>Tambah ke Board
                    </button>
                </div>
            </form>
        </div>

        <div class="row g-3">
            @foreach ($kolomBoard as $kodeStatus => $infoKolom)
                <div class="col-lg-4">
                    <div class="cl-board-col">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="cl-badge {{ $infoKolom['badge'] }}">
                                <i class="fa-solid {{ $infoKolom['ikon'] }} me-1"></i>{{ $infoKolom['judul'] }}
                            </span>
                            <span class="cl-ket fw-bold">{{ $subTugasPerStatus[$kodeStatus]->count() }} tugas</span>
                        </div>

                        @forelse ($subTugasPerStatus[$kodeStatus] as $sub)
                            @php
                                $lewatTenggat = $sub->tenggat_waktu && $sub->status !== 'done' && now()->gt($sub->tenggat_waktu);
                            @endphp
                            <div class="cl-board-card">
                                <div class="fw-semibold mb-1" style="font-size: 14px;">{{ $sub->judul }}</div>
                                @if ($sub->deskripsi)
                                    <div class="cl-desc mb-2" style="font-size: 12.5px;">{{ $sub->deskripsi }}</div>
                                @endif

                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-2">
                                    <div class="cl-orang">
                                        @include('karya._avatar', ['orang' => $sub->penerima])
                                        <span class="cl-orang-nama" style="font-size: 12.5px;">{{ $sub->penerima->nama_lengkap ?? '-' }}</span>
                                    </div>
                                    @if ($sub->tenggat_waktu)
                                        <span class="cl-ket {{ $lewatTenggat ? 'text-danger fw-semibold' : '' }}">
                                            <i class="fa-regular fa-clock me-1"></i>{{ $sub->tenggat_waktu->translatedFormat('d M, H:i') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="cl-board-card-foot">
                                    <form action="{{ route('murid.kelompok.subtugas.status', [$kelompok->id, $sub->id]) }}" method="POST"
                                        class="cl-board-status-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="cl-select-compact" onchange="this.form.submit()" aria-label="Ubah status sub-tugas">
                                            @foreach (\App\Models\SubTugasKelompok::LABEL_STATUS as $nilaiStatus => $labelStatus)
                                                <option value="{{ $nilaiStatus }}" {{ $sub->status === $nilaiStatus ? 'selected' : '' }}>
                                                    {{ $labelStatus }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                    <form action="{{ route('murid.kelompok.subtugas.destroy', [$kelompok->id, $sub->id]) }}" method="POST"
                                        class="cl-board-del-form" onsubmit="return confirm('Hapus sub-tugas ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cl-btn cl-btn-sm cl-btn-top" title="Hapus sub-tugas" aria-label="Hapus sub-tugas">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="cl-ket text-center py-4 my-auto">Belum ada tugas di kolom ini.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
