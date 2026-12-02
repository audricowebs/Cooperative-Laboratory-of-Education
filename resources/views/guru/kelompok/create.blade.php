@extends('layout.app')

@section('title', 'Tambah Kelompok')
@section('page-title', 'Kelompok Belajar')

@section('content')
    @if ($daftarTugas->isEmpty())
        {{-- tidak bisa buat kelompok tanpa tugas berjenis Kelompok --}}
        <div class="cl-empty" style="max-width: 600px; margin: 0 auto;">
            <h2 class="cl-h2 mb-2">Tambah Kelompok</h2>
            Belum ada tugas berjenis <strong>Kelompok</strong> yang kamu buat.
            Buat dulu tugasnya di halaman <strong>Tugas-Tugas</strong>.
            <div class="mt-3">
                <a href="{{ route('guru.kelompok.index') }}" class="cl-btn-outline">
                    <i class="fa-solid fa-arrow-left"></i>Kembali
                </a>
            </div>
        </div>
    @else
        {{-- pilihan cara pembagian kelompok: pilih anggota sendiri atau diacak sistem --}}
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="cl-pills">
                <button type="button" class="cl-pill mode-pilih" data-mode="manual">Pilih Anggota Sendiri</button>
                <button type="button" class="cl-pill mode-pilih" data-mode="acak">
                    <i class="fa-solid fa-shuffle me-1"></i>Acak Otomatis
                </button>
            </div>
        </div>

        {{-- ================= MODE ACAK OTOMATIS ================= --}}
        <form action="{{ route('guru.kelompok.acak') }}" method="POST" class="cl-form-card" id="formAcak" style="display: none;" novalidate>
            @csrf
            <input type="hidden" name="_mode" value="acak">
            <div class="d-flex justify-content-end mb-2">
                <a href="{{ route('guru.kelompok.index') }}" class="cl-btn-outline">
                    <i class="fa-solid fa-arrow-left"></i>Kembali
                </a>
            </div>

            <p class="cl-desc mb-3">
                Murid pada kelas terpilih yang <strong>belum memiliki kelompok</strong> di tugas ini akan diacak
                sistem lalu dibagi menjadi kelompok baru. Nomor kelompok lanjut dari yang sudah ada.
            </p>

            <div class="mb-3">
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
            <div class="mb-3">
                <label class="cl-label">Pilih Kelas</label>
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

            <div class="mb-3">
                <label for="jumlahPerKelompok" class="cl-label">Jumlah Orang per Kelompok</label>
                <input type="number" name="jumlah_per_kelompok" id="jumlahPerKelompok" min="2"
                    class="cl-input @error('jumlah_per_kelompok') is-invalid @enderror" style="max-width: 220px;"
                    value="{{ old('jumlah_per_kelompok', 3) }}">
                <div class="small" style="color: #777;">Minimal 2 orang. Sisa pembagian otomatis digabung ke kelompok terakhir.</div>
                @error('jumlah_per_kelompok')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsiAcak" class="cl-label">Deskripsi Kelompok</label>
                <textarea name="deskripsi" id="deskripsiAcak" rows="4"
                    class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="cl-btn cl-btn-lg">
                    <i class="fa-solid fa-shuffle me-1"></i>Acak &amp; Buat Kelompok
                </button>
            </div>
        </form>

        {{-- ================= MODE PILIH ANGGOTA SENDIRI ================= --}}
        <form action="{{ route('guru.kelompok.store') }}" method="POST" class="cl-form-card" id="formManual" novalidate>
            @csrf
            <input type="hidden" name="_mode" value="manual">
            <div class="d-flex justify-content-end mb-2">
                <a href="{{ route('guru.kelompok.index') }}" class="cl-btn-outline">
                    <i class="fa-solid fa-arrow-left"></i>Kembali
                </a>
            </div>

            {{-- hanya tugas milik guru ini yang berjenis Kelompok --}}
            <div class="mb-3">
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

            <div class="mb-3">
                <label for="nomor" class="cl-label">Nomor Kelompok</label>
                <input type="number" name="nomor" id="nomor" min="1" class="cl-input @error('nomor') is-invalid @enderror"
                    value="{{ old('nomor') }}">
                @error('nomor')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- kelas mengikuti tugas yang dipilih (pilih satu) --}}
            <div class="mb-3">
                <label class="cl-label">Pilih Kelas</label>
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

            <div class="mb-3">
                <label for="deskripsi" class="cl-label">Deskripsi Kelompok</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- anggota: minimal 2 murid dari kelas yang dipilih --}}
            <div class="mb-3">
                <label class="cl-label">
                    Pilih Anggota Kelompok <span style="color: #777;">(minimal 2 murid dari kelas yang dipilih)</span>
                </label>
                <div id="hintKelas" class="small mb-1" style="color: #777;">
                    Pilih tugas dan kelas dulu untuk melihat daftar murid.
                </div>
                <div class="cl-list cl-list-cols" id="kotakAnggota" style="display: none;">
                    @foreach ($daftarMurid as $murid)
                        <label class="form-check anggota-item" data-kelas="{{ $murid->kelas_id }}">
                            <input class="form-check-input" type="checkbox" name="anggota[]" value="{{ $murid->id }}"
                                {{ in_array($murid->id, (array) old('anggota', [])) ? 'checked' : '' }}>
                            <span class="form-check-label">{{ $murid->nama_lengkap }}</span>
                        </label>
                    @endforeach
                </div>
                @if ($errors->has('anggota') || $errors->has('anggota.*'))
                    <small class="cl-error">
                        {{ $errors->first('anggota') ?: $errors->first('anggota.*') }}
                    </small>
                @endif
            </div>

            <div class="text-center">
                <button type="submit" class="cl-btn cl-btn-lg">Simpan</button>
            </div>
        </form>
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
            }

            $('#tugas_id').on('change', terapkanFilter);
            $('input[name="kelas_id"]').on('change', terapkanFilter);

            // terapkan juga saat halaman dibuka (biar isian lama setelah error tetap tampil)
            terapkanFilter();
        });
    </script>
@endpush
