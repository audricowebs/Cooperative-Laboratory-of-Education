@extends('layout.app')

@section('title', 'Penilaian')
@section('page-title', 'Penilaian')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Penilaian</h2>
            <p class="cl-sub mb-0">Nilai dan beri saran untuk tugas yang sudah dikumpulkan murid.</p>
        </div>
        {{-- rekap nilai: per tugas atau semua tugas milik guru --}}
        <button type="button" class="cl-btn cl-btn-blue" data-bs-toggle="collapse" data-bs-target="#rekapPanel" aria-expanded="false">
            <i class="fa-solid fa-file-excel"></i>Rekap Nilai
        </button>
    </div>

    {{-- toolbar: pencarian, filter kelas, dan panel unduh rekap nilai --}}
    <div class="cl-panel p-0 overflow-hidden mb-4">
        <div class="cl-toolbar">
            {{-- cari berdasarkan nama murid atau judul tugas --}}
            <form action="{{ route('guru.penilaian.index') }}" method="GET" class="cl-search" style="flex: 1 1 280px; max-width: 420px;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" class="cl-input" aria-label="Cari"
                    placeholder="Cari nama murid atau judul tugas..." value="{{ $search }}">
            </form>

            {{-- filter kelas (pencarian tetap dibawa supaya tidak hilang) --}}
            <div class="cl-pills">
                <a href="{{ route('guru.penilaian.index', array_filter(['search' => $search])) }}"
                    class="cl-pill {{ $kelasId > 0 ? '' : 'active' }}">Semua</a>
                @foreach ($daftarKelas as $kelas)
                    <a href="{{ route('guru.penilaian.index', array_filter(['search' => $search, 'kelas' => $kelas->id])) }}"
                        class="cl-pill {{ $kelasId == $kelas->id ? 'active' : '' }}">{{ $kelas->nama_kelas }}</a>
                @endforeach
            </div>
        </div>

        <div class="collapse" id="rekapPanel">
            <div class="cl-rekap">
                <form action="{{ route('guru.penilaian.rekap') }}" method="GET">
                    <div class="cl-rekap-grid">
                        <div>
                            <label class="cl-label" for="modeRekap">Mode Rekap</label>
                            <select name="mode" id="modeRekap" class="cl-input">
                                <option value="tugas">Per Tugas</option>
                                <option value="semua">Semua Tugas</option>
                            </select>
                        </div>
                        <div id="kolomTugas">
                            <label class="cl-label">Pilih Tugas</label>
                            <select name="tugas_id" class="cl-input">
                                <option value="">Pilih tugas...</option>
                                @foreach ($daftarTugasRekap as $tugasRekap)
                                    <option value="{{ $tugasRekap->id }}">{{ $tugasRekap->judul }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- kelas: dipakai di kedua mode (per tugas maupun semua tugas) --}}
                        <div id="kolomKelas">
                            <label class="cl-label">Kelas</label>
                            <select name="kelas_id" class="cl-input">
                                <option value="">Semua Kelas</option>
                                @foreach ($daftarKelas as $kelasRekap)
                                    <option value="{{ $kelasRekap->id }}">{{ $kelasRekap->nama_kelas }}</option>
                                @endforeach
                            </select>
                            {{-- sesuai dokumen: rekap hanya berisi nilai yang sudah dinilai (khusus mode semua tugas) --}}
                            <div class="form-check mt-2" id="opsiDinilai" style="display: none;">
                                <input class="form-check-input" type="checkbox" name="hanya_dinilai" id="hanyaDinilai" checked>
                                <label class="form-check-label" for="hanyaDinilai">
                                    Hanya yang sudah dinilai
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="cl-rekap-aksi">
                        <button type="submit" class="cl-btn">
                            <i class="fa-solid fa-download"></i>Unduh Excel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- tabel pengumpulan dari tugas yang dibuat guru ini --}}
    <div class="cl-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>Tugas</th>
                        <th>Nama</th>
                        <th>Rombel (Kelas)</th>
                        <th>Kelompok</th>
                        <th>Nilai</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPengumpulan as $pengumpulan)
                        <tr>
                            <td><div class="cl-tabel-judul">{{ $pengumpulan->tugas->judul }}</div></td>
                            <td>
                                <div class="cl-orang-tabel">
                                    @include('karya._avatar', ['orang' => $pengumpulan->siswa])
                                    <strong>{{ $pengumpulan->siswa->nama_lengkap }}</strong>
                                </div>
                            </td>
                            <td>{{ $pengumpulan->kelas->nama_kelas ?? '-' }}</td>
                            {{-- nomor kelompok untuk tugas kelompok, '-' untuk tugas individu --}}
                            <td>{{ $pengumpulan->kelompok ? 'Kelompok ' . $pengumpulan->kelompok->nomor : '-' }}</td>
                            <td>
                                @if ($pengumpulan->status_pengumpulan === 'perlu_revisi')
                                    <span class="cl-badge cl-badge-late">
                                        <i class="fa-solid fa-rotate-left"></i>Perlu Revisi
                                    </span>
                                @elseif ($pengumpulan->nilai !== null)
                                    <span class="cl-badge cl-badge-ok cl-badge-nilai">
                                        <i class="fa-solid fa-check"></i>{{ (float) $pengumpulan->nilai }}
                                    </span>
                                @else
                                    <span class="cl-badge cl-badge-wait">Menunggu Nilai</span>
                                @endif
                            </td>
                            <td class="text-end">
                                {{-- "Nilai" kalau belum dinilai, "Periksa" kalau revisi, "Edit" kalau sudah dinilai --}}
                                <a href="{{ route('guru.penilaian.edit', $pengumpulan->id) }}"
                                    class="cl-btn cl-btn-sm {{ $pengumpulan->nilai !== null ? 'cl-btn-gray' : ($pengumpulan->status_pengumpulan === 'perlu_revisi' ? 'cl-btn-amber' : 'cl-btn-blue') }}">
                                    {{ $pengumpulan->nilai !== null ? 'Edit' : ($pengumpulan->status_pengumpulan === 'perlu_revisi' ? 'Periksa' : 'Nilai') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="cl-tabel-kosong">
                                    <i class="fa-regular fa-folder-open"></i>
                                    Belum ada pengumpulan yang bisa dinilai.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // field yang tersembunyi dinonaktifkan biar tidak ikut terkirim
            function tampilRekap() {
                var perTugas = $('#modeRekap').val() == 'tugas';
                $('#kolomTugas').toggle(perTugas).find('select').prop('disabled', ! perTugas);
                $('#opsiDinilai').toggle(! perTugas).find('input').prop('disabled', perTugas);
            }
            $('#modeRekap').on('change', tampilRekap);
            tampilRekap();
        });
    </script>
@endpush
