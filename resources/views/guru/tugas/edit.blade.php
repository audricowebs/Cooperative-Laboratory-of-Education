@extends('layout.app')

@section('title', 'Edit Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    {{-- kalau habis gagal validasi, pakai isian terakhir user; kalau baru dibuka, pakai data tersimpan --}}
    @php
        $kelasTerpilih = session()->hasOldInput() ? (array) old('kelas', []) : $kelasDipilih;
        $muridTerpilih = session()->hasOldInput() ? (array) old('murid', []) : $muridDipilih;
    @endphp

    <form action="{{ route('guru.tugas.update', $tugas->id) }}" method="POST" class="cl-form-card" novalidate>
        @csrf
        @method('PUT')
        <div class="d-flex justify-content-end mb-2">
            <a href="{{ route('guru.tugas.show', $tugas->id) }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
        </div>

        <div class="mb-3">
            <label for="judul" class="cl-label">Judul Tugas</label>
            <input type="text" name="judul" id="judul" class="cl-input @error('judul') is-invalid @enderror"
                value="{{ old('judul', $tugas->judul) }}" maxlength="255">
            @error('judul')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Kelas (boleh lebih dari satu) --}}
        <div class="mb-3">
            <label class="cl-label">Pilih Kelas</label>
            <div class="cl-chips">
                @foreach ($daftarKelas as $kelas)
                    <label class="cl-chip">
                        <input type="checkbox" name="kelas[]" value="{{ $kelas->id }}"
                            {{ in_array($kelas->id, $kelasTerpilih) ? 'checked' : '' }}>
                        <span>{{ $kelas->nama_kelas }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Murid perorangan (opsional) --}}
        <div class="mb-3">
            <label for="cariMurid" class="cl-label">
                Tambah Murid Perorangan <span style="color: #777;">(opsional, bisa dari kelas mana pun)</span>
            </label>
            <input type="text" id="cariMurid" class="cl-input mb-2" placeholder="Cari nama, kelas, atau rayon...">
            <div class="cl-list" id="daftarMurid">
                @forelse ($daftarMurid as $murid)
                    <label class="form-check murid-item"
                        data-cari="{{ strtolower($murid->nama_lengkap . ' ' . ($murid->kelas->nama_kelas ?? '') . ' ' . $murid->rayon) }}">
                        <input class="form-check-input" type="checkbox" name="murid[]" value="{{ $murid->id }}"
                            {{ in_array($murid->id, $muridTerpilih) ? 'checked' : '' }}>
                        <span class="form-check-label">
                            {{ $murid->nama_lengkap }}
                            <span style="color: #777; font-size: 12px;">- {{ $murid->kelas->nama_kelas ?? 'Tanpa kelas' }}@if ($murid->rayon), {{ $murid->rayon }}@endif</span>
                        </span>
                    </label>
                @empty
                    <div class="small" style="color: #777;">Belum ada data murid.</div>
                @endforelse
            </div>
            @if ($errors->has('kelas') || $errors->has('murid') || $errors->has('kelas.*') || $errors->has('murid.*'))
                <small class="cl-error">
                    {{ $errors->first('kelas') ?: ($errors->first('murid') ?: ($errors->first('kelas.*') ?: $errors->first('murid.*'))) }}
                </small>
            @endif
        </div>

        {{-- Jenis tugas --}}
        <div class="mb-3">
            <label class="cl-label">Jenis Tugas (Individu/Kelompok)</label>
            <div class="cl-chips">
                <label class="cl-chip">
                    <input type="radio" name="jenis" value="Individu" {{ old('jenis', $tugas->jenis) == 'Individu' ? 'checked' : '' }}>
                    <span>Individu</span>
                </label>
                <label class="cl-chip">
                    <input type="radio" name="jenis" value="Kelompok" {{ old('jenis', $tugas->jenis) == 'Kelompok' ? 'checked' : '' }}>
                    <span>Kelompok</span>
                </label>
            </div>
            @error('jenis')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tenggat" class="cl-label">Tanggal Waktu</label>
            <input type="datetime-local" name="tenggat" id="tenggat" class="cl-input @error('tenggat') is-invalid @enderror"
                value="{{ old('tenggat', $tugas->tenggat->format('Y-m-d\TH:i')) }}">
            @error('tenggat')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="cl-label">Deskripsi Tugas</label>
            <textarea name="deskripsi" id="deskripsi" rows="5"
                class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
            @error('deskripsi')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="text-center">
            <button type="submit" class="cl-btn cl-btn-lg">Simpan</button>
        </div>
    </form>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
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
