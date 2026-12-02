@extends('layout.app')

@section('title', 'Penilaian')
@section('page-title', 'Penilaian')

@section('content')
    {{-- baris atas: pencarian, filter kelas, dan unduh rekap nilai --}}
    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
        {{-- cari berdasarkan nama murid atau judul tugas --}}
        <form action="{{ route('guru.penilaian.index') }}" method="GET" class="cl-search">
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

        {{-- rekap nilai: per tugas atau semua tugas milik guru --}}
        <button type="button" class="cl-btn cl-btn-gray cl-btn-md" data-bs-toggle="collapse"
            data-bs-target="#rekapPanel" aria-expanded="false">Rekap Nilai</button>
    </div>

    <div class="collapse" id="rekapPanel">
        <div class="card card-body mb-4">
            <form action="{{ route('guru.penilaian.rekap') }}" method="GET">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="cl-label">Mode Rekap</label>
                        <select name="mode" id="modeRekap" class="cl-input">
                            <option value="tugas">Per Tugas</option>
                            <option value="semua">Semua Tugas</option>
                        </select>
                    </div>
                    <div class="col-md-4" id="kolomTugas">
                        <label class="cl-label">Pilih Tugas</label>
                        <select name="tugas_id" class="cl-input">
                            <option value="">Pilih tugas...</option>
                            @foreach ($daftarTugasRekap as $tugasRekap)
                                <option value="{{ $tugasRekap->id }}">{{ $tugasRekap->judul }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- kelas: dipakai di kedua mode (per tugas maupun semua tugas) --}}
                    <div class="col-md-4" id="kolomKelas">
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
                            <label class="form-check-label" for="hanyaDinilai" style="font-size: 12px;">
                                Hanya yang sudah dinilai
                            </label>
                        </div>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="cl-btn cl-btn-md" style="padding: 0 48px;">Unduh Excel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- tabel pengumpulan dari tugas yang dibuat guru ini --}}
    <div class="table-responsive">
        <table class="cl-table">
            <thead>
                <tr>
                <th>Tugas</th>
                <th>Nama</th>
                <th>Rombel (Kelas)</th>
                <th>Kelompok</th>
                <th>Nilai</th>
                <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPengumpulan as $pengumpulan)
                    <tr>
                    <td>{{ $pengumpulan->tugas->judul }}</td>
                    <td>{{ $pengumpulan->siswa->nama_lengkap }}</td>
                    <td>{{ $pengumpulan->kelas->nama_kelas ?? '-' }}</td>
                    {{-- nomor kelompok untuk tugas kelompok, '-' untuk tugas individu --}}
                    <td>{{ $pengumpulan->kelompok ? 'Kelompok ' . $pengumpulan->kelompok->nomor : '-' }}</td>
                        {{-- "?" selama belum dinilai --}}
                        <td>{{ $pengumpulan->nilai !== null ? (float) $pengumpulan->nilai : '?' }}</td>
                        <td>
                            {{-- "Nilai" kalau belum dinilai, "Edit" kalau sudah --}}
                            <a href="{{ route('guru.penilaian.edit', $pengumpulan->id) }}" class="cl-btn cl-btn-sm">
                                {{ $pengumpulan->nilai !== null ? 'Edit' : 'Nilai' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="color: #777;">
                            Belum ada pengumpulan yang bisa dinilai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
