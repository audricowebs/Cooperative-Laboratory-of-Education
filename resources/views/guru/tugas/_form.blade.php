{{-- Form tambah & edit tugas (dipakai bersama). $tugas bernilai null saat menambah tugas baru. --}}
@php
    $sedangEdit = ! empty($tugas->id);
    // habis gagal validasi -> pakai isian terakhir user. baru dibuka -> pakai data tersimpan
    $kelasTerpilih = session()->hasOldInput() ? (array) old('kelas', []) : (array) ($kelasDipilih ?? []);
    $muridTerpilih = session()->hasOldInput() ? (array) old('murid', []) : (array) ($muridDipilih ?? []);
@endphp

<div class="cl-form-wrap">
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Tugas' : 'Tambah Tugas' }}</h2>
            <p class="cl-sub mb-0">
                {{ $sedangEdit ? 'Ubah detail tugas atau siapa saja yang mengerjakannya.' : 'Isi detail tugas, lalu pilih kelas atau murid yang mengerjakannya.' }}
            </p>
        </div>
        <a href="{{ $sedangEdit ? route('guru.tugas.show', $tugas->id) : route('guru.tugas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    <form action="{{ $sedangEdit ? route('guru.tugas.update', $tugas->id) : route('guru.tugas.store') }}" method="POST"
        class="cl-form-card" novalidate>
        @csrf
        @if ($sedangEdit)
            @method('PUT')
        @endif

        {{-- 1. Informasi tugas --}}
        <div class="cl-sub-header">
            <span class="no">1</span><strong>Informasi Tugas</strong>
        </div>

        <div class="cl-field">
            <label for="judul" class="cl-label">Judul Tugas</label>
            <input type="text" name="judul" id="judul" class="cl-input @error('judul') is-invalid @enderror"
                value="{{ old('judul', $tugas->judul ?? '') }}" maxlength="255" required
                placeholder="Contoh: Poster Kampanye Hemat Air">
            @error('judul')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-field">
            <label for="mapel_id" class="cl-label">Mata Pelajaran</label>
            <select name="mapel_id" id="mapel_id" class="cl-input @error('mapel_id') is-invalid @enderror" required>
                <option value="">Pilih Mapel...</option>
                @foreach ($daftarMapelSaya as $mapelSaya)
                    <option value="{{ $mapelSaya->id }}" {{ old('mapel_id', $tugas->mapel_id ?? '') == $mapelSaya->id ? 'selected' : '' }}>
                        {{ $mapelSaya->nama_mapel }}
                    </option>
                @endforeach
            </select>
            <small class="cl-field-hint">Daftar ini mengikuti mapel yang Anda ampu.</small>
            @error('mapel_id')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-field">
            <label class="cl-label">Jenis Tugas</label>
            <div class="cl-radio-row">
                <label class="cl-radio-card jenis-item">
                    <input type="radio" name="jenis" value="Individu" {{ old('jenis', $tugas->jenis ?? 'Individu') == 'Individu' ? 'checked' : '' }}>
                    <span class="rc-ico"><i class="fa-solid fa-user"></i></span>
                    <span class="rc-text">
                        <strong>Individu</strong>
                        <small>Setiap murid mengerjakan dan mengumpulkan sendiri</small>
                    </span>
                </label>
                <label class="cl-radio-card jenis-item">
                    <input type="radio" name="jenis" value="Kelompok" {{ old('jenis', $tugas->jenis ?? 'Individu') == 'Kelompok' ? 'checked' : '' }}>
                    <span class="rc-ico"><i class="fa-solid fa-people-group"></i></span>
                    <span class="rc-text">
                        <strong>Kelompok</strong>
                        <small>Dikerjakan bersama satu kelompok</small>
                    </span>
                </label>
            </div>
            @error('jenis')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- 2. Siapa yang mengerjakan --}}
        <div class="cl-sub-header">
            <span class="no">2</span><strong>Kelas &amp; Murid yang Mengerjakan</strong>
        </div>

        <div class="cl-field">
            <label class="cl-label">Pilih Kelas <small>boleh lebih dari satu</small></label>
            <div class="cl-chips">
                @forelse ($daftarKelas as $kelas)
                    <label class="cl-chip">
                        <input type="checkbox" name="kelas[]" value="{{ $kelas->id }}"
                            {{ in_array($kelas->id, $kelasTerpilih) ? 'checked' : '' }}>
                        <span>{{ $kelas->nama_kelas }}</span>
                    </label>
                @empty
                    <span class="cl-sub">Belum ada data kelas.</span>
                @endforelse
            </div>
        </div>

        <div class="cl-field mb-0">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <label for="cariMurid" class="cl-label mb-0">Tambah Murid Perorangan <small>opsional, bisa dari kelas mana pun</small></label>
                <div class="cl-search" style="flex: 0 1 300px;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="cariMurid" class="cl-input" placeholder="Cari nama, kelas, atau rayon..." autocomplete="off">
                </div>
            </div>
            <div class="cl-list cl-list-cols mt-2" id="daftarMurid">
                @forelse ($daftarMurid as $murid)
                    <label class="form-check murid-item"
                        data-cari="{{ strtolower($murid->nama_lengkap . ' ' . ($murid->kelas->nama_kelas ?? '') . ' ' . $murid->rayon) }}">
                        <input class="form-check-input" type="checkbox" name="murid[]" value="{{ $murid->id }}"
                            {{ in_array($murid->id, $muridTerpilih) ? 'checked' : '' }}>
                        <span class="form-check-label">
                            <span class="cl-nama">{{ $murid->nama_lengkap }}</span>
                            <span class="cl-ket">{{ $murid->kelas->nama_kelas ?? 'Tanpa kelas' }}@if ($murid->rayon) · {{ $murid->rayon }}@endif</span>
                        </span>
                    </label>
                @empty
                    <div class="cl-sub" style="grid-column: 1 / -1;">Belum ada data murid.</div>
                @endforelse
            </div>
            <span class="cl-field-hint" id="jumlahMurid">0 murid terpilih</span>
            @if ($errors->has('kelas') || $errors->has('murid') || $errors->has('kelas.*') || $errors->has('murid.*'))
                <small class="cl-error">{{ $errors->first('kelas') ?: ($errors->first('murid') ?: ($errors->first('kelas.*') ?: $errors->first('murid.*'))) }}</small>
            @endif
        </div>

        {{-- 3. Waktu & instruksi --}}
        <div class="cl-sub-header">
            <span class="no">3</span><strong>Jadwal &amp; Instruksi</strong>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="cl-field">
                    <label for="tenggat" class="cl-label">Tanggal &amp; Jam Tenggat</label>
                    <input type="datetime-local" name="tenggat" id="tenggat" class="cl-input @error('tenggat') is-invalid @enderror"
                        value="{{ old('tenggat', $sedangEdit ? $tugas->tenggat->format('Y-m-d\TH:i') : '') }}" required>
                    <small class="cl-field-hint">{{ $sedangEdit ? 'Tenggat boleh diubah kapan saja.' : 'Tidak boleh lebih awal dari waktu sekarang.' }}</small>
                    @error('tenggat')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>

        <div class="cl-field mb-0">
            <label for="deskripsi" class="cl-label">Deskripsi / Instruksi Tugas</label>
            <textarea name="deskripsi" id="deskripsi" rows="6" class="cl-input @error('deskripsi') is-invalid @enderror" required
                placeholder="Jelaskan apa yang harus dikerjakan, langkah-langkahnya, dan hasil yang diharapkan.">{{ old('deskripsi', $tugas->deskripsi ?? '') }}</textarea>
            @error('deskripsi')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-form-aksi">
            <a href="{{ route('guru.tugas.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
            <button type="submit" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-floppy-disk"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Simpan Tugas' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(function() {
            // hitung murid perorangan yang dicentang
            var hitungMurid = function() {
                $('#jumlahMurid').text($('#daftarMurid input:checked').length + ' murid terpilih');
            };
            hitungMurid();
            $('#daftarMurid').on('change', 'input[type="checkbox"]', hitungMurid);

            // filter daftar murid saat mengetik di kolom pencarian
            $('#cariMurid').on('keyup', function() {
                var kata = $(this).val().toLowerCase();
                $('#daftarMurid .murid-item').each(function() {
                    $(this).toggle($(this).attr('data-cari').indexOf(kata) > -1);
                });
            });
        });
    </script>
@endpush
