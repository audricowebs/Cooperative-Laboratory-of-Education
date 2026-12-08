{{-- form pertemuan (dipakai buat & edit). $pertemuan = null berarti mode buat --}}
@php $sedangEdit = ! is_null($pertemuan); @endphp

<form action="{{ $sedangEdit ? route('guru.presensi.update', $pertemuan->id) : route('guru.presensi.store') }}"
    method="POST" novalidate>
    @csrf
    @if ($sedangEdit)
        @method('PUT')
    @endif

    <div class="cl-field">
        <label class="cl-label" for="kelas_id">Kelas <small>wajib</small></label>
        <select name="kelas_id" id="kelas_id" class="cl-input" required>
            <option value="">Pilih kelas...</option>
            @foreach ($daftarKelas as $kelas)
                <option value="{{ $kelas->id }}" {{ old('kelas_id', $pertemuan->kelas_id ?? '') == $kelas->id ? 'selected' : '' }}>
                    {{ $kelas->nama_kelas }}
                </option>
            @endforeach
        </select>
        @error('kelas_id')<small class="cl-error">{{ $message }}</small>@enderror
        @if ($sedangEdit && $pertemuan->absensi()->exists())
            <small class="cl-field-hint"><i class="fa-solid fa-triangle-exclamation"></i> Kalau kelas diganti, absensi murid yang tidak ada di kelas barunya akan dihapus.</small>
        @endif
    </div>

    <div class="cl-field">
        <label class="cl-label" for="mapel_id">Mata Pelajaran <small>wajib · mapel yang kamu ampu</small></label>
        <select name="mapel_id" id="mapel_id" class="cl-input" required>
            <option value="">Pilih mapel...</option>
            @foreach ($daftarMapelSaya as $mapelSaya)
                <option value="{{ $mapelSaya->id }}" {{ old('mapel_id', $pertemuan->mapel_id ?? '') == $mapelSaya->id ? 'selected' : '' }}>
                    {{ $mapelSaya->nama_mapel }}
                </option>
            @endforeach
        </select>
        @error('mapel_id')<small class="cl-error">{{ $message }}</small>@enderror
    </div>

    <div class="cl-field">
        <label class="cl-label" for="tanggal">Tanggal Pertemuan <small>wajib</small></label>
        <input type="date" name="tanggal" id="tanggal" class="cl-input" required
            value="{{ old('tanggal', isset($pertemuan) ? $pertemuan->tanggal->format('Y-m-d') : now()->format('Y-m-d')) }}">
        @error('tanggal')<small class="cl-error">{{ $message }}</small>@enderror
    </div>

    <div class="cl-field">
        <label class="cl-label" for="topik">Topik / Materi Hari Itu <small>opsional</small></label>
        <input type="text" name="topik" id="topik" class="cl-input"
            value="{{ old('topik', $pertemuan->topik ?? '') }}"
            placeholder="misal: Routing dan Controller">
        @error('topik')<small class="cl-error">{{ $message }}</small>@enderror
    </div>

    <div class="cl-form-aksi">
        <a href="{{ route('guru.presensi.index') }}" class="cl-btn cl-btn-gray">Batal</a>
        <button type="submit" class="cl-btn cl-btn-blue">
            @if ($sedangEdit)
                <i class="fa-solid fa-floppy-disk"></i>Simpan Perubahan
            @else
                <i class="fa-solid fa-arrow-right"></i>Buat &amp; Isi Absensi
            @endif
        </button>
    </div>
</form>
