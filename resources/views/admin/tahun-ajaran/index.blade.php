@extends('layout.app')

@section('title', 'Tahun Ajaran & Kenaikan Kelas')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Manajemen Tahun Ajaran &amp; Kenaikan Kelas</h2>
            <p class="cl-sub mb-0">Kelola tahun ajaran/semester aktif dan proses kenaikan kelas murid secara massal.</p>
        </div>
        <a href="{{ route('admin.tahun-ajaran.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Tambah Tahun Ajaran
        </a>
    </div>

    {{-- Tabel Tahun Ajaran --}}
    <div class="cl-panel p-0 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th>Kelas Terkait</th>
                        <th>Jadwal Terkait</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarTahunAjaran as $ta)
                        <tr>
                            <td><div class="cl-tabel-judul">{{ $ta->nama }}</div></td>
                            <td><span class="cl-tag">{{ $ta->semester }}</span></td>
                            <td>
                                @if ($ta->is_active)
                                    <span class="cl-badge cl-badge-ok"><i class="fa-solid fa-circle-check me-1"></i>Aktif</span>
                                @else
                                    <span class="cl-badge cl-badge-deadline"><i class="fa-solid fa-box-archive me-1"></i>Arsip</span>
                                @endif
                            </td>
                            <td>{{ $ta->kelas_count }} kelas</td>
                            <td>{{ $ta->jadwal_count }} jadwal</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    @if (! $ta->is_active)
                                        <form action="{{ route('admin.tahun-ajaran.aktifkan', $ta->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-blue">
                                                <i class="fa-solid fa-check"></i>Aktifkan
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.tahun-ajaran.edit', $ta->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                                        <i class="fa-solid fa-pen"></i>Edit
                                    </a>
                                    @if (! $ta->is_active)
                                        <form action="{{ route('admin.tahun-ajaran.destroy', $ta->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus tahun ajaran {{ $ta->labelLengkap() }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                                                <i class="fa-solid fa-trash"></i>Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="cl-tabel-kosong">
                                    <i class="fa-regular fa-calendar"></i>
                                    Belum ada tahun ajaran. Klik <strong>Tambah Tahun Ajaran</strong> untuk memulai.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Panel Kenaikan Kelas Massal --}}
    <div class="cl-form-card">
        <div class="cl-sub-header">
            <span class="no"><i class="fa-solid fa-graduation-cap"></i></span>
            <strong>Kenaikan Kelas Massal</strong>
        </div>
        <p class="cl-sub mb-3">Pilih kelas asal, centang murid yang naik kelas, lalu pilih kelas tujuan pada tahun ajaran/tingkat berikutnya.</p>

        <form action="{{ route('admin.tahun-ajaran.kenaikan') }}" method="POST" novalidate>
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="cl-field mb-0">
                        <label for="kelas_asal_id" class="cl-label">Kelas Asal</label>
                        <select name="kelas_asal_id" id="kelas_asal_id" class="cl-input @error('kelas_asal_id') is-invalid @enderror" required>
                            <option value="">Pilih Kelas Asal...</option>
                            @foreach ($daftarKelas as $kelas)
                                <option value="{{ $kelas->id }}" {{ old('kelas_asal_id') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                    @if ($kelas->tahunAjaran) ({{ $kelas->tahunAjaran->labelLengkap() }}) @endif
                                    — {{ $kelas->murid_count }} murid
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_asal_id')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="cl-field mb-0">
                        <label for="kelas_tujuan_id" class="cl-label">Kelas Tujuan</label>
                        <select name="kelas_tujuan_id" id="kelas_tujuan_id" class="cl-input @error('kelas_tujuan_id') is-invalid @enderror" required>
                            <option value="">Pilih Kelas Tujuan...</option>
                            @foreach ($daftarKelas as $kelas)
                                <option value="{{ $kelas->id }}" {{ old('kelas_tujuan_id') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                    @if ($kelas->tahunAjaran) ({{ $kelas->tahunAjaran->labelLengkap() }}) @endif
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_tujuan_id')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="cl-field mb-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <label class="cl-label mb-0">Pilih Murid yang Naik Kelas</label>
                        <span class="cl-tag" id="hitungTerpilih" style="display: none;">0 dipilih</span>
                    </div>
                    <button type="button" class="cl-btn cl-btn-sm cl-btn-gray" id="pilihSemuaMurid" style="display: none;">
                        <i class="fa-solid fa-check-double"></i><span>Pilih Semua</span>
                    </button>
                </div>

                <div class="cl-alert cl-alert-warn mb-2" id="peringatanKelasSama" style="display: none;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Kelas asal dan kelas tujuan tidak boleh sama.</span>
                </div>

                <div class="cl-tidak-ada mb-2" id="hintAsal">
                    <i class="fa-solid fa-circle-info"></i>Pilih kelas asal terlebih dahulu untuk menampilkan daftar murid.
                </div>

                <div class="cl-list cl-list-cols" id="daftarMuridKenaikan" style="display: none;">
                    @foreach ($muridPerKelas as $kelasIdGroup => $muridList)
                        @foreach ($muridList as $murid)
                            <label class="form-check murid-kenaikan-item" data-kelas="{{ $kelasIdGroup }}">
                                <input class="form-check-input" type="checkbox" name="murid_ids[]" value="{{ $murid->id }}"
                                    {{ in_array($murid->id, (array) old('murid_ids', [])) ? 'checked' : '' }}>
                                <span class="form-check-label">
                                    <span class="cl-nama">{{ $murid->nama_lengkap }}</span>
                                    <span class="cl-ket">{{ '@' . $murid->username }}</span>
                                </span>
                            </label>
                        @endforeach
                    @endforeach
                </div>

                @if ($errors->has('murid_ids') || $errors->has('murid_ids.*'))
                    <small class="cl-error">{{ $errors->first('murid_ids') ?: $errors->first('murid_ids.*') }}</small>
                @endif
            </div>

            <div class="cl-form-aksi">
                <button type="submit" class="cl-btn cl-btn-blue cl-btn-lg" id="tombolKenaikan">
                    <i class="fa-solid fa-angles-up"></i>Proses Kenaikan Kelas
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            function perbaruiStatusKenaikan() {
                var asal = $('#kelas_asal_id').val() || '';
                var tujuan = $('#kelas_tujuan_id').val() || '';
                var jumlahChecked = $('.murid-kenaikan-item:visible input[type="checkbox"]:checked').length;
                var totalVisible = $('.murid-kenaikan-item:visible').length;
                var kelasSama = asal !== '' && tujuan !== '' && asal === tujuan;

                $('#peringatanKelasSama').toggle(kelasSama);
                $('#hitungTerpilih').toggle(totalVisible > 0).text(jumlahChecked + ' dari ' + totalVisible + ' dipilih');
                $('#pilihSemuaMurid span').text(totalVisible > 0 && jumlahChecked === totalVisible ? 'Batalkan Semua' : 'Pilih Semua');
                $('#tombolKenaikan').prop('disabled', kelasSama);
            }

            function filterMuridKenaikan() {
                var kelasAsal = $('#kelas_asal_id').val() || '';
                var jumlahTampil = 0;

                $('.murid-kenaikan-item').each(function () {
                    var cocok = kelasAsal !== '' && String($(this).data('kelas')) === String(kelasAsal);
                    $(this).toggle(cocok);
                    if (! cocok) {
                        $(this).find('input').prop('checked', false);
                    } else {
                        jumlahTampil++;
                    }
                });

                $('#daftarMuridKenaikan').toggle(jumlahTampil > 0);
                $('#pilihSemuaMurid').toggle(jumlahTampil > 0);
                $('#hintAsal').toggle(kelasAsal === '' || jumlahTampil === 0);
                $('#hintAsal').html(
                    kelasAsal === ''
                        ? '<i class="fa-solid fa-circle-info"></i>Pilih kelas asal terlebih dahulu untuk menampilkan daftar murid.'
                        : '<i class="fa-solid fa-circle-info"></i>Tidak ada murid di kelas asal yang dipilih.'
                );
                perbaruiStatusKenaikan();
            }

            $('#kelas_asal_id, #kelas_tujuan_id').on('change', filterMuridKenaikan);
            $(document).on('change', '.murid-kenaikan-item input[type="checkbox"]', perbaruiStatusKenaikan);

            $('#pilihSemuaMurid').on('click', function () {
                var $checks = $('.murid-kenaikan-item:visible input[type="checkbox"]');
                var semuaTerpilih = $checks.length > 0 && $checks.filter(':checked').length === $checks.length;
                $checks.prop('checked', ! semuaTerpilih);
                perbaruiStatusKenaikan();
            });

            filterMuridKenaikan();
        });
    </script>
@endpush
