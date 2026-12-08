{{-- form tambah & edit pengumuman. $pengumuman bernilai null saat menambah baru --}}
@php $sedangEdit = ! empty($pengumuman->id); @endphp

<div class="cl-form-wrap">
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Pengumuman' : 'Buat Pengumuman' }}</h2>
            <p class="cl-sub mb-0">Pengumuman tampil di beranda guru &amp; murid, 3 terbaru.</p>
        </div>
        <a href="{{ route('admin.pengumuman.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    <form action="{{ $sedangEdit ? route('admin.pengumuman.update', $pengumuman->id) : route('admin.pengumuman.store') }}"
        method="POST" class="cl-form-card" novalidate>
        @csrf
        @if ($sedangEdit)
            @method('PUT')
        @endif

        <div class="cl-field">
            <label for="judul" class="cl-label">Judul</label>
            <input type="text" name="judul" id="judul" class="cl-input @error('judul') is-invalid @enderror"
                value="{{ old('judul', $pengumuman->judul ?? '') }}" maxlength="150" required
                placeholder="Contoh: Libur tanggal 15 Desember">
            @error('judul')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-field mb-0">
            <label for="isi" class="cl-label">Isi Pengumuman</label>
            <textarea name="isi" id="isi" rows="6" class="cl-input @error('isi') is-invalid @enderror" required
                placeholder="Tulis isi pengumuman di sini.">{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
            @error('isi')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-form-aksi">
            <a href="{{ route('admin.pengumuman.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
            <button type="submit" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-paper-plane"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Publikasikan' }}
            </button>
        </div>
    </form>
</div>
