@extends('layout.app')

@section('title', 'Edit Kelompok')
@section('page-title', 'Kelompok Belajar')

@section('content')
    <form action="{{ route('guru.kelompok.update', $kelompok->id) }}" method="POST" class="cl-form-card" novalidate>
        @csrf
        @method('PUT')
        <div class="d-flex justify-content-end mb-2">
            <a href="{{ route('guru.kelompok.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
        </div>

        <h2 class="cl-h2 text-center mb-4">Edit Kelompok {{ $kelompok->nomor }}</h2>

        {{-- tugas kelompok tidak dapat diubah saat edit --}}
        <div class="mb-3">
            <label class="cl-label">Tugas</label>
            <select id="tugas_id" class="cl-input" disabled>
                <option selected data-kelas="{{ $kelompok->tugas->tugasKelas->pluck('kelas_id')->implode(',') }}">
                    {{ $kelompok->tugas->judul }}
                </option>
            </select>
            <small class="cl-k">Tugas tidak dapat diubah saat mengedit kelompok.</small>
        </div>

        <div class="mb-3">
            <label for="nomor" class="cl-label">Nomor Kelompok</label>
            <input type="number" name="nomor" id="nomor" min="1" class="cl-input @error('nomor') is-invalid @enderror"
                value="{{ old('nomor', $kelompok->nomor) }}">
            @error('nomor')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- kelas mengikuti tugas kelompok (pilih satu) --}}
        <div class="mb-3">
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

        <div class="mb-3">
            <label for="deskripsi" class="cl-label">Deskripsi Kelompok</label>
            <textarea name="deskripsi" id="deskripsi" rows="4"
                class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kelompok->deskripsi) }}</textarea>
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
                Pilih kelas dulu untuk melihat daftar murid.
            </div>
            <div class="cl-list cl-list-cols" id="kotakAnggota" style="display: none;">
                @foreach ($daftarMurid as $murid)
                    <label class="form-check anggota-item" data-kelas="{{ $murid->kelas_id }}">
                        <input class="form-check-input" type="checkbox" name="anggota[]" value="{{ $murid->id }}"
                            {{ in_array($murid->id, (array) old('anggota', $anggotaDipilih)) ? 'checked' : '' }}>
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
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
            }

            $('input[name="kelas_id"]').on('change', terapkanFilter);
            terapkanFilter();   // dijalankan saat halaman dibuka (isian lama tetap tampil)
        });
    </script>
@endpush
