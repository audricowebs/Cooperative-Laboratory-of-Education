@extends('layout.app')

@section('title', 'Tambah Kelompok')
@section('page-title', 'Kelompok Belajar')

@section('content')
    @if ($daftarTugas->isEmpty())
        {{-- tidak bisa buat kelompok tanpa tugas berjenis Kelompok --}}
        <div class="cl-page-head">
            <a href="{{ route('guru.kelompok.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
        </div>
        <div class="cl-empty" style="max-width: 600px; margin: 0 auto;">
            <i class="fa-solid fa-people-group cl-empty-ico"></i>
            <h2 class="cl-h2 mb-2">Belum Ada Tugas Kelompok</h2>
            <p class="mb-3" style="color: var(--cl-muted); font-size: 13.5px;">
                Buat dulu tugas berjenis <strong>Kelompok</strong> di halaman <strong>Tugas-Tugas</strong>, baru kelompok bisa dibuat.
            </p>
            <a href="{{ route('guru.tugas.create') }}" class="cl-btn cl-btn-blue">
                <i class="fa-solid fa-plus"></i>Buat Tugas Kelompok
            </a>
        </div>
    @else
        <div class="cl-form-wrap">
            <div class="cl-page-head">
                <div>
                    <h2 class="cl-h2">Tambah Kelompok</h2>
                    <p class="cl-sub mb-0">Pilih anggotanya sendiri, atau biarkan sistem mengacaknya.</p>
                </div>
                <a href="{{ route('guru.kelompok.index') }}" class="cl-btn-outline">
                    <i class="fa-solid fa-arrow-left"></i>Kembali
                </a>
            </div>

            {{-- pilihan cara pembagian kelompok: pilih anggota sendiri atau diacak sistem --}}
            <div class="cl-segmen mb-4">
                <button type="button" class="cl-pill mode-pilih" data-mode="manual">
                    <i class="fa-solid fa-hand-pointer"></i>Pilih Anggota Sendiri
                </button>
                <button type="button" class="cl-pill mode-pilih" data-mode="acak">
                    <i class="fa-solid fa-shuffle"></i>Acak Otomatis
                </button>
            </div>

            {{-- ================= MODE ACAK OTOMATIS ================= --}}
            <form action="{{ route('guru.kelompok.acak') }}" method="POST" class="cl-form-card" id="formAcak" style="display: none;" novalidate>
                @csrf
                <input type="hidden" name="_mode" value="acak">

                <div class="cl-info-card cl-petunjuk mb-4">
                    <span class="ic-ico i-amber"><i class="fa-solid fa-shuffle"></i></span>
                    <div class="ic-text">
                        <div class="cl-v mb-1">Cara kerja acak</div>
                        <div class="cl-desc">
                            Murid pada kelas terpilih yang <strong>belum memiliki kelompok</strong> di tugas ini diacak sistem
                            lalu dibagi menjadi kelompok baru. Nomor kelompok lanjut dari yang sudah ada.
                        </div>
                    </div>
                </div>

                {{-- hanya tugas milik guru ini yang berjenis Kelompok --}}
                <div class="cl-field">
                    <label for="tugasAcak" class="cl-label">Pilih Tugas Kelompok</label>
                    <select name="tugas_id" id="tugasAcak" class="cl-input @error('tugas_id') is-invalid @enderror">
                        <option value="">Pilih Tugas...</option>
                        @foreach ($daftarTugas as $tugas)
                            <option value="{{ $tugas->id }}"
                                data-kelas="{{ $tugas->tugasKelas->pluck('kelas_id')->implode(',') }}"
                                {{ old('tugas_id') == $tugas->id ? 'selected' : '' }}>
                                {{ $tugas->judul }} ({{ $tugas->tenggat->translatedFormat('d M, H:i') }})
                            </option>
                        @endforeach
                    </select>
                    @error('tugas_id')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- kelas mengikuti tugas yang dipilih (pilih satu) --}}
                <div class="cl-field">
                    <label class="cl-label">Pilih Kelas <small>mengikuti tugas yang dipilih</small></label>
                    <div class="cl-chips">
                        @foreach ($daftarKelas as $kelas)
                            <label class="cl-chip kelas-item-acak" data-kelas="{{ $kelas->id }}" style="display: none;">
                                <input type="radio" name="kelas_id" value="{{ $kelas->id }}">
                                <span>{{ $kelas->nama_kelas }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('kelas_id')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-field">
                    <label for="jumlahPerKelompok" class="cl-label">Jumlah Orang per Kelompok</label>
                    <input type="number" name="jumlah_per_kelompok" id="jumlahPerKelompok" min="2"
                        class="cl-input cl-input-kecil @error('jumlah_per_kelompok') is-invalid @enderror"
                        value="{{ old('jumlah_per_kelompok', 3) }}">
                    <small class="cl-field-hint">Minimal 2 orang. Sisa pembagian otomatis digabung ke kelompok terakhir.</small>
                    @error('jumlah_per_kelompok')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-field mb-0">
                    <label for="deskripsiAcak" class="cl-label">Deskripsi Kelompok</label>
                    <textarea name="deskripsi" id="deskripsiAcak" rows="4"
                        class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-form-aksi">
                    <button type="submit" class="cl-btn cl-btn-lg">
                        <i class="fa-solid fa-shuffle"></i>Acak &amp; Buat Kelompok
                    </button>
                </div>
            </form>

            {{-- ================= MODE PILIH ANGGOTA SENDIRI ================= --}}
            <form action="{{ route('guru.kelompok.store') }}" method="POST" class="cl-form-card" id="formManual" novalidate>
                @csrf
                <input type="hidden" name="_mode" value="manual">

                <div class="cl-sub-header">
                    <span class="no">1</span><strong>Tugas &amp; Kelas</strong>
                </div>

                <div class="row">
                    <div class="col-lg-7">
                        <div class="cl-field">
                            {{-- hanya tugas milik guru ini yang berjenis Kelompok --}}
                            <label for="tugas_id" class="cl-label">Pilih Tugas</label>
                            <select name="tugas_id" id="tugas_id" class="cl-input @error('tugas_id') is-invalid @enderror">
                                <option value="">Pilih Tugas...</option>
                                @foreach ($daftarTugas as $tugas)
                                    <option value="{{ $tugas->id }}"
                                        data-kelas="{{ $tugas->tugasKelas->pluck('kelas_id')->implode(',') }}"
                                        {{ old('tugas_id') == $tugas->id ? 'selected' : '' }}>
                                        {{ $tugas->judul }} ({{ $tugas->tenggat->translatedFormat('d M, H:i') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('tugas_id')
                                <small class="cl-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="cl-field">
                            <label for="nomor" class="cl-label">Nomor Kelompok</label>
                            <input type="number" name="nomor" id="nomor" min="1" class="cl-input @error('nomor') is-invalid @enderror"
                                value="{{ old('nomor') }}">
                            @error('nomor')
                                <small class="cl-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- kelas mengikuti tugas yang dipilih (pilih satu) --}}
                <div class="cl-field">
                    <label class="cl-label">Pilih Kelas <small>mengikuti tugas yang dipilih</small></label>
                    <div class="cl-chips">
                        @foreach ($daftarKelas as $kelas)
                            <label class="cl-chip kelas-item" data-kelas="{{ $kelas->id }}" style="display: none;">
                                <input type="radio" name="kelas_id" value="{{ $kelas->id }}"
                                    {{ old('kelas_id') == $kelas->id ? 'checked' : '' }}>
                                <span>{{ $kelas->nama_kelas }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('kelas_id')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-field">
                    <label for="deskripsi" class="cl-label">Deskripsi Kelompok</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                        class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-sub-header">
                    <span class="no">2</span><strong>Anggota Kelompok</strong>
                </div>

                {{-- anggota: minimal 2 murid dari kelas yang dipilih --}}
                <div class="cl-field mb-0">
                    <label class="cl-label">Pilih Anggota <small>minimal 2 murid dari kelas yang dipilih</small></label>
                    <div class="cl-tidak-ada mb-2" id="hintKelas">
                        <i class="fa-solid fa-circle-info"></i>Pilih tugas dan kelas dulu untuk melihat daftar murid.
                    </div>
                    <div class="cl-list cl-list-cols" id="kotakAnggota" style="display: none;">
                        @foreach ($daftarMurid as $murid)
                            <label class="form-check anggota-item" data-kelas="{{ $murid->kelas_id }}">
                                <input class="form-check-input" type="checkbox" name="anggota[]" value="{{ $murid->id }}"
                                    {{ in_array($murid->id, (array) old('anggota', [])) ? 'checked' : '' }}>
                                <span class="form-check-label">
                                    <span class="cl-nama">{{ $murid->nama_lengkap }}</span>
                                    @if ($murid->rayon)
                                        <span class="cl-ket">{{ $murid->rayon }}</span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <span class="cl-field-hint" id="jumlahAnggota">0 anggota terpilih</span>
                    @if ($errors->has('anggota') || $errors->has('anggota.*'))
                        <small class="cl-error">
                            {{ $errors->first('anggota') ?: $errors->first('anggota.*') }}
                        </small>
                    @endif
                </div>

                <div class="cl-form-aksi">
                    <button type="submit" class="cl-btn cl-btn-lg">
                        <i class="fa-solid fa-floppy-disk"></i>Simpan Kelompok
                    </button>
                </div>
            </form>
        </div>
    @endif
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            // ganti mode pembagian kelompok (manual / acak)
            function terapkanMode(mode) {
                $('.mode-pilih').removeClass('active').filter('[data-mode="' + mode + '"]').addClass('active');
                $('#formManual').toggle(mode === 'manual');
                $('#formAcak').toggle(mode === 'acak');
            }

            // setelah error validasi, form yang isinya salah yang ditampilkan
            terapkanMode('{{ old('_mode', 'manual') }}');

            $('.mode-pilih').on('click', function() {
                terapkanMode($(this).attr('data-mode'));
            });

            // panel acak: tampilkan chip kelas sesuai kelas yang dituju tugas terpilih
            function terapkanKelasAcak() {
                var kelasTugas = ($('#tugasAcak option:selected').attr('data-kelas') || '').split(',').filter(Boolean);

                $('.kelas-item-acak').each(function() {
                    var cocok = kelasTugas.indexOf($(this).attr('data-kelas')) > -1;
                    $(this).toggle(cocok);
                    if (! cocok) $(this).find('input').prop('checked', false);
                });
            }

            $('#tugasAcak').on('change', terapkanKelasAcak);
            terapkanKelasAcak();

            // hitung anggota yang dicentang
            function hitungAnggota() {
                $('#jumlahAnggota').text($('#kotakAnggota input:checked').length + ' anggota terpilih');
            }

            // tampilkan chip kelas & murid sesuai tugas dan kelas yang dipilih
            function terapkanFilter() {
                var kelasTugas = ($('#tugas_id option:selected').attr('data-kelas') || '').split(',').filter(Boolean);

                // chip kelas: hanya kelas yang dituju tugas ini
                $('.kelas-item').each(function() {
                    var cocok = kelasTugas.indexOf($(this).attr('data-kelas')) > -1;
                    $(this).toggle(cocok);
                    if (! cocok) $(this).find('input').prop('checked', false);
                });

                // kotak anggota: hanya murid dari kelas yang dipilih
                var kelasDipilih = $('input[name="kelas_id"]:checked').val() || '';
                $('.anggota-item').each(function() {
                    var cocok = kelasDipilih !== '' && $(this).attr('data-kelas') === kelasDipilih;
                    $(this).toggle(cocok);
                    if (! cocok) $(this).find('input').prop('checked', false);
                });

                $('#kotakAnggota').toggle(kelasDipilih !== '');
                $('#hintKelas').toggle(kelasDipilih === '');
                hitungAnggota();
            }

            $('#tugas_id').on('change', terapkanFilter);
            $('input[name="kelas_id"]').on('change', terapkanFilter);
            $('#kotakAnggota').on('change', 'input[type="checkbox"]', hitungAnggota);

            // terapkan juga saat halaman dibuka (biar isian lama setelah error tetap tampil)
            terapkanFilter();
        });
    </script>
@endpush
