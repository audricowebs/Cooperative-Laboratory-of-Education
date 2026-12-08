{{-- form tambah & edit kelas. $kelas bernilai null saat menambah baru --}}
@php $sedangEdit = ! empty($kelas->id); @endphp

<div class="cl-form-wrap">
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Kelas' : 'Tambah Kelas' }}</h2>
            <p class="cl-sub mb-0">Nama kelas dipakai saat mendaftarkan murid, membuat tugas, dan membuat jadwal.</p>
        </div>
        <a href="{{ route('admin.kelas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    <form action="{{ $sedangEdit ? route('admin.kelas.update', $kelas->id) : route('admin.kelas.store') }}" method="POST"
        class="cl-form-card" novalidate>
        @csrf
        @if ($sedangEdit)
            @method('PUT')
        @endif

        <div class="cl-field">
            <label for="tahun_ajaran_id" class="cl-label">Tahun Ajaran <small>opsional (otomatis tahun aktif)</small></label>
            <select name="tahun_ajaran_id" id="tahun_ajaran_id" class="cl-input @error('tahun_ajaran_id') is-invalid @enderror">
                <option value="">Gunakan Tahun Ajaran Aktif</option>
                @foreach ($daftarTahunAjaran ?? [] as $ta)
                    <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $kelas->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : '' }}>
                        {{ $ta->labelLengkap() }}{{ $ta->is_active ? ' — Aktif' : '' }}
                    </option>
                @endforeach
            </select>
            @error('tahun_ajaran_id')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-field mb-0">
            <label for="nama_kelas" class="cl-label">Nama Kelas</label>
            <input type="text" name="nama_kelas" id="nama_kelas" class="cl-input @error('nama_kelas') is-invalid @enderror"
                value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}" maxlength="100" required
                placeholder="Contoh: PPLG XI-1">
            @error('nama_kelas')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-field mb-0">
            <label for="wali_id" class="cl-label">Wali Kelas <small>opsional</small></label>
            <select name="wali_id" id="wali_id" class="cl-input @error('wali_id') is-invalid @enderror">
                <option value="">Belum ada wali kelas</option>
                @forelse ($daftarGuru as $guru)
                    <option value="{{ $guru->id }}" {{ old('wali_id', $kelas->wali_id ?? '') == $guru->id ? 'selected' : '' }}>
                        {{ $guru->nama_lengkap }} — {{ $guru->mapelList->pluck('nama_mapel')->implode(', ') ?: 'tanpa mapel' }}
                    </option>
                @empty
                    <option value="" disabled>Belum ada akun guru, buat dulu di menu Akun Pengguna</option>
                @endforelse
            </select>
            <small class="cl-field-hint">Wali kelas tampil di halaman detail kelas bersama daftar muridnya.</small>
            @error('wali_id')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-form-aksi">
            <a href="{{ route('admin.kelas.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
            <button type="submit" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-floppy-disk"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Simpan Kelas' }}
            </button>
        </div>
    </form>
</div>
