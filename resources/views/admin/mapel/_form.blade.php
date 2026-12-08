{{-- form tambah & edit mata pelajaran. $mapel bernilai null saat menambah baru --}}
@php $sedangEdit = ! empty($mapel->id); @endphp

<div class="cl-form-wrap">
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}</h2>
            <p class="cl-sub mb-0">Nama mapel tampil di tugas guru, jadwal pelajaran, dan kartu laporan murid.</p>
        </div>
        <a href="{{ route('admin.mapel.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    <form action="{{ $sedangEdit ? route('admin.mapel.update', $mapel->id) : route('admin.mapel.store') }}" method="POST"
        class="cl-form-card" novalidate>
        @csrf
        @if ($sedangEdit)
            @method('PUT')
        @endif

        <div class="cl-field mb-0">
            <label for="nama_mapel" class="cl-label">Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" id="nama_mapel" class="cl-input @error('nama_mapel') is-invalid @enderror"
                value="{{ old('nama_mapel', $mapel->nama_mapel ?? '') }}" maxlength="100" required
                placeholder="Contoh: Pemrograman Web">
            @error('nama_mapel')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-form-aksi">
            <a href="{{ route('admin.mapel.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
            <button type="submit" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-floppy-disk"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Simpan Mapel' }}
            </button>
        </div>
    </form>
</div>
