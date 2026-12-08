@extends('layout.app')

@section('title', 'Detail Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('guru.tugas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <div class="d-flex gap-2">
            {{-- salin: buat duplikat tugas dengan penerima yang sama --}}
            <form action="{{ route('guru.tugas.salin', $tugas->id) }}" method="POST">
                @csrf
                <button type="submit" class="cl-btn cl-btn-gray" title="Buat salinan tugas ini">
                    <i class="fa-solid fa-copy"></i>Salin
                </button>
            </form>
            <a href="{{ route('guru.tugas.edit', $tugas->id) }}" class="cl-btn cl-btn-gray">
                <i class="fa-solid fa-pen"></i>Edit
            </a>
            {{-- hapus dengan konfirmasi; pengumpulan dan nilai tugas ini ikut terhapus --}}
            <form action="{{ route('guru.tugas.destroy', $tugas->id) }}" method="POST"
                onsubmit="return confirm('Hapus tugas ini? Kelompok, pengumpulan, dan nilai murid pada tugas ini juga akan terhapus dan tidak bisa dibatalkan.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="cl-btn cl-btn-top">
                    <i class="fa-solid fa-trash"></i>Hapus
                </button>
            </form>
        </div>
    </div>

    {{-- banner judul + info ringkas --}}
    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Detail Tugas</div>
        <h1 class="cl-heading">{{ $tugas->judul }}</h1>
        <div class="cl-task-meta mt-3 mb-0">
            <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-book-open"></i>{{ $tugas->mapel->nama_mapel }}</span>
            <span class="cl-tag {{ $tugas->jenis == 'Kelompok' ? 'cl-tag-kelompok' : 'cl-tag-individu' }}">{{ $tugas->jenis }}</span>
            <span class="cl-badge cl-badge-deadline"><i class="fa-regular fa-calendar"></i>Tenggat {{ $tugas->tenggat->translatedFormat('d M Y, H:i') }}</span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="cl-info-card">
                <span class="ic-ico"><i class="fa-solid fa-book-open"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Mata Pelajaran</div>
                    <div class="cl-v">{{ $tugas->mapel->nama_mapel }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cl-info-card">
                <span class="ic-ico i-amber"><i class="fa-regular fa-clock"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Tenggat Waktu</div>
                    <div class="cl-v">{{ $tugas->tenggat->translatedFormat('d M Y, H:i') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cl-info-card">
                <span class="ic-ico i-blue"><i class="fa-solid {{ $tugas->jenis == 'Kelompok' ? 'fa-people-group' : 'fa-user' }}"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Dikerjakan Secara</div>
                    <div class="cl-v">{{ $tugas->jenis }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cl-info-card">
                <span class="ic-ico i-green"><i class="fa-solid fa-inbox"></i></span>
                <div class="ic-text">
                    <div class="cl-k">Pengumpulan Masuk</div>
                    <div class="cl-v">{{ $jumlahPengumpulan }} murid</div>
                </div>
            </div>
        </div>
    </div>

    <div class="cl-panel mb-4">
        <h2 class="cl-h2 mb-3">Deskripsi Tugas</h2>
        <div class="cl-desc">{!! nl2br(e($tugas->deskripsi)) !!}</div>
    </div>

    {{-- pantauan pengumpulan: siapa yang sudah dan belum mengumpulkan --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="cl-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="cl-h2 mb-0">Sudah Mengumpulkan</h2>
                    <span class="cl-tag cl-tag-hijau">{{ $pengumpulanMasuk->count() }}</span>
                </div>
                @forelse ($pengumpulanMasuk as $pengumpulan)
                    @if ($tugas->jenis == 'Kelompok')
                        <div class="cl-baris-orang mb-2">
                            <span class="cl-avatar">{{ $pengumpulan->kelompok->nomor }}</span>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div>
                                    <a href="{{ route('guru.kelompok.show', $pengumpulan->kelompok->id) }}" class="cl-link-aktif">
                                        Kelompok {{ $pengumpulan->kelompok->nomor }}
                                    </a>
                                    <span class="cl-ket">({{ $pengumpulan->kelompok->anggotaKelompok->map(fn ($anggota) => $anggota->user->nama_lengkap)->implode(', ') }})</span>
                                </div>
                                <div class="cl-ket"><i class="fa-regular fa-clock"></i> {{ $pengumpulan->waktu_kumpul->translatedFormat('d M Y, H:i') }}</div>
                            </div>
                            @if ($pengumpulan->nilai !== null)
                                <span class="cl-nilai-besar">{{ $pengumpulan->nilai }}</span>
                            @endif
                        </div>
                    @else
                        <div class="cl-baris-orang mb-2">
                            <span class="cl-avatar">{{ strtoupper(substr($pengumpulan->siswa->nama_lengkap, 0, 1)) }}</span>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div>{{ $pengumpulan->siswa->nama_lengkap }}
                                    <span class="cl-ket">({{ $pengumpulan->siswa->kelas->nama_kelas ?? 'Tanpa kelas' }})</span>
                                </div>
                                <div class="cl-ket"><i class="fa-regular fa-clock"></i> {{ $pengumpulan->waktu_kumpul->translatedFormat('d M Y, H:i') }}</div>
                            </div>
                            @if ($pengumpulan->nilai !== null)
                                <span class="cl-nilai-besar">{{ $pengumpulan->nilai }}</span>
                            @endif
                        </div>
                    @endif
                @empty
                    <div class="cl-belum"><i class="fa-regular fa-hourglass-half"></i>Belum ada pengumpulan yang masuk.</div>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="cl-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="cl-h2 mb-0">Belum Mengumpulkan</h2>
                    @if ($tugas->jenis == 'Kelompok')
                        <span class="cl-tag">{{ $belumKelompok->count() + $tanpaKelompok->count() }}</span>
                    @else
                        <span class="cl-tag">{{ $belumIndividu->count() }}</span>
                    @endif
                </div>

                @if ($tugas->jenis == 'Kelompok')
                    {{-- tugas kelompok: yang belum dihitung per kelompok, plus murid tanpa kelompok --}}
                    @forelse ($belumKelompok as $kelompok)
                        <div class="cl-baris-orang mb-2">
                            <span class="cl-avatar cl-avatar-merah">{{ $kelompok->nomor }}</span>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div>
                                    <a href="{{ route('guru.kelompok.show', $kelompok->id) }}" class="cl-link-aktif">
                                        Kelompok {{ $kelompok->nomor }}
                                    </a>
                                </div>
                                <div class="cl-ket">{{ $kelompok->anggotaKelompok->map(fn ($anggota) => $anggota->user->nama_lengkap)->implode(', ') ?: 'Belum ada anggota' }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="cl-belum is-ok"><i class="fa-solid fa-circle-check"></i>Semua kelompok sudah mengumpulkan!</div>
                    @endforelse

                    @if ($tanpaKelompok->isNotEmpty())
                        <div class="cl-ket mt-3 mb-1"><i class="fa-solid fa-triangle-exclamation"></i> Belum gabung kelompok ({{ $tanpaKelompok->count() }})</div>
                        @foreach ($tanpaKelompok as $murid)
                            <div class="cl-baris-orang mb-2">
                                <span class="cl-avatar">{{ strtoupper(substr($murid->nama_lengkap, 0, 1)) }}</span>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div>{{ $murid->nama_lengkap }}</div>
                                    <div class="cl-ket">{{ $murid->kelas->nama_kelas ?? 'Tanpa kelas' }}</div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @else
                    {{-- tugas individu: langsung per murid --}}
                    @forelse ($belumIndividu as $murid)
                        <div class="cl-baris-orang mb-2">
                            <span class="cl-avatar">{{ strtoupper(substr($murid->nama_lengkap, 0, 1)) }}</span>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div>{{ $murid->nama_lengkap }}</div>
                                <div class="cl-ket">{{ $murid->kelas->nama_kelas ?? 'Tanpa kelas' }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="cl-belum is-ok"><i class="fa-solid fa-circle-check"></i>Semua murid sudah mengumpulkan!</div>
                    @endforelse
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="cl-panel h-100">
                <h2 class="cl-h2 mb-3">Kelas yang Menerima</h2>
                @forelse ($tugas->tugasKelas->map(fn ($tugasKelas) => $tugasKelas->kelas->nama_kelas)->sort() as $namaKelas)
                    <span class="cl-tag mb-1">{{ $namaKelas }}</span>
                @empty
                    <span class="cl-sub">Tidak ada kelas, tugas ini hanya untuk murid perorangan.</span>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="cl-panel h-100">
                <h2 class="cl-h2 mb-3">Murid Perorangan</h2>
                @forelse ($tugas->tugasMurid as $tugasMurid)
                    <div class="cl-baris-orang mb-2">
                        <span class="cl-avatar">{{ strtoupper(substr($tugasMurid->user->nama_lengkap, 0, 1)) }}</span>
                        <span>
                            {{ $tugasMurid->user->nama_lengkap }}
                            <span class="cl-ket">({{ $tugasMurid->user->kelas->nama_kelas ?? 'Tanpa kelas' }})</span>
                        </span>
                    </div>
                @empty
                    <span class="cl-sub">Tidak ada murid perorangan tambahan.</span>
                @endforelse
            </div>
        </div>
    </div>
@endsection
