@php $sedangEdit = ! empty($tahunAjaran->id); @endphp

<div class="cl-form-wrap">
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Tahun Ajaran' : 'Tambah Tahun Ajaran' }}</h2>
            <p class="cl-sub mb-0">Kelola periode akademik agar kelas dan jadwal terarsip rapi setiap semester.</p>
        </div>
        <a href="{{ route('admin.tahun-ajaran.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    <form action="{{ $sedangEdit ? route('admin.tahun-ajaran.update', $tahunAjaran->id) : route('admin.tahun-ajaran.store') }}"
        method="POST" class="cl-form-card" novalidate>
        @csrf
        @if ($sedangEdit)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <div class="cl-field">
                    <label for="nama" class="cl-label">Nama Tahun Ajaran</label>
                    <input type="text" name="nama" id="nama" maxlength="50"
                        class="cl-input @error('nama') is-invalid @enderror"
                        value="{{ old('nama', $tahunAjaran->nama ?? '') }}" placeholder="Contoh: 2026/2027" required>
                    @error('nama')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="cl-field">
                    <label for="semester" class="cl-label">Semester</label>
                    <select name="semester" id="semester" class="cl-input @error('semester') is-invalid @enderror" required>
                        @foreach (\App\Models\TahunAjaran::SEMESTER as $sem)
                            <option value="{{ $sem }}" {{ old('semester', $tahunAjaran->semester ?? 'Ganjil') === $sem ? 'selected' : '' }}>
                                {{ $sem }}
                            </option>
                        @endforeach
                    </select>
                    @error('semester')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>

        <div class="cl-field mb-0">
            <label class="form-check">
                <input type="checkbox" class="form-check-input" name="is_active" value="1"
                    {{ old('is_active', $tahunAjaran->is_active ?? false) ? 'checked' : '' }}>
                <span class="form-check-label">Jadikan sebagai tahun ajaran aktif saat ini</span>
            </label>
        </div>

        <div class="cl-form-aksi">
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
            <button type="submit" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-floppy-disk"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Simpan Tahun Ajaran' }}
            </button>
        </div>
    </form>
</div>
