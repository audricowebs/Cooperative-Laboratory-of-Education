@extends('layout.app')

@section('title', 'Edit Kelompok')
@section('page-title', 'Kelompok Belajar')

@section('content')
    <div class="cl-form-wrap">
        <div class="cl-page-head">
            <div>
                <h2 class="cl-h2">Edit Kelompok {{ $kelompok->nomor }}</h2>
                <p class="cl-sub mb-0">Tugasnya terkunci, tapi kelas, anggota, dan deskripsi masih bisa diubah.</p>
            </div>
            <a href="{{ route('guru.kelompok.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
        </div>

        <form action="{{ route('guru.kelompok.update', $kelompok->id) }}" method="POST" class="cl-form-card" novalidate>
            @csrf
            @method('PUT')

            <div class="cl-sub-header">
                <span class="no">1</span><strong>Tugas &amp; Kelas</strong>
            </div>

            {{-- tugas kelompok tidak dapat diubah saat edit --}}
            <div class="row">
                <div class="col-lg-7">
                    <div class="cl-field">
                        <label for="tugas_id" class="cl-label">Tugas <small>terkunci</small></label>
                        <select id="tugas_id" class="cl-input" disabled>
                            <option selected data-kelas="{{ $kelompok->tugas->tugasKelas->pluck('kelas_id')->implode(',') }}">
                                {{ $kelompok->tugas->judul }}
                            </option>
                        </select>
                        <small class="cl-field-hint">Tugas tidak dapat diubah saat mengedit kelompok.</small>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cl-field">
                        <label for="nomor" class="cl-label">Nomor Kelompok</label>
                        <input type="number" name="nomor" id="nomor" min="1" class="cl-input @error('nomor') is-invalid @enderror"
                            value="{{ old('nomor', $kelompok->nomor) }}">
                        @error('nomor')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- kelas mengikuti tugas kelompok (pilih satu) --}}
            <div class="cl-field">
                <label class="cl-label">Pilih Kelas</label>
                <div class="cl-chips">
                    @foreach ($daftarKelas as $kelas)
                        <label class="cl-chip kelas-item" data-kelas="{{ $kelas->id }}" style="display: none;">
                            <input type="radio" name="kelas_id" value="{{ $kelas->id }}"
                                {{ old('kelas_id', $kelompok->kelas_id) == $kelas->id ? 'checked' : '' }}>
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
                    class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kelompok->deskripsi) }}</textarea>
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
                    <i class="fa-solid fa-circle-info"></i>Pilih kelas dulu untuk melihat daftar murid.
                </div>
                <div class="cl-list cl-list-cols" id="kotakAnggota" style="display: none;">
                    @foreach ($daftarMurid as $murid)
                        <label class="form-check anggota-item" data-kelas="{{ $murid->kelas_id }}">
                            <input class="form-check-input" type="checkbox" name="anggota[]" value="{{ $murid->id }}"
                                {{ in_array($murid->id, (array) old('anggota', $anggotaDipilih)) ? 'checked' : '' }}>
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
                <a href="{{ route('guru.kelompok.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
                <button type="submit" class="cl-btn cl-btn-lg">
                    <i class="fa-solid fa-floppy-disk"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // hitung anggota yang dicentang
            function hitungAnggota() {
                $('#jumlahAnggota').text($('#kotakAnggota input:checked').length + ' anggota terpilih');
            }

            // tampilkan chip kelas & murid sesuai tugas (terkunci) dan kelas yang dipilih
            function terapkanFilter() {
                var kelasTugas = ($('#tugas_id option:selected').attr('data-kelas') || '').split(',').filter(Boolean);

                $('.kelas-item').each(function() {
                    var cocok = kelasTugas.indexOf($(this).attr('data-kelas')) > -1;
                    $(this).toggle(cocok);
                    if (! cocok) $(this).find('input').prop('checked', false);
                });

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

            $('input[name="kelas_id"]').on('change', terapkanFilter);
            $('#kotakAnggota').on('change', 'input[type="checkbox"]', hitungAnggota);
            terapkanFilter();   // dijalankan saat halaman dibuka (isian lama tetap tampil)
        });
    </script>
@endpush
