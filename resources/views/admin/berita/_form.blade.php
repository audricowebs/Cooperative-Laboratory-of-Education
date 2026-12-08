{{-- form tambah & edit berita/agenda. $berita bernilai null saat menambah baru --}}
@php $sedangEdit = ! empty($berita->id); @endphp

<div class="cl-form-wrap">
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Berita/Agenda' : 'Tulis Berita/Agenda' }}</h2>
            <p class="cl-sub mb-0">Slug URL dibuat otomatis dari judul.</p>
        </div>
        <a href="{{ route('admin.berita.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    <form action="{{ $sedangEdit ? route('admin.berita.update', $berita) : route('admin.berita.store') }}"
        method="POST" class="cl-form-card" novalidate>
        @csrf
        @if ($sedangEdit)
            @method('PUT')
        @endif

        <div class="cl-field">
            <label for="judul" class="cl-label">Judul</label>
            <input type="text" name="judul" id="judul" class="cl-input @error('judul') is-invalid @enderror"
                value="{{ old('judul', $berita->judul ?? '') }}" maxlength="180" required
                placeholder="Contoh: Pameran Karya Siswa Semester Ganjil">
            @error('judul')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-7 cl-field">
                <label for="kategori" class="cl-label">Jenis</label>
                <select name="kategori" id="kategori" class="cl-input @error('kategori') is-invalid @enderror" required>
                    @foreach (['berita' => 'Berita', 'agenda' => 'Agenda'] as $nilai => $label)
                        <option value="{{ $nilai }}"
                            {{ old('kategori', $berita->kategori ?? 'berita') === $nilai ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('kategori')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-5 cl-field">
                <label for="tanggal" class="cl-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="cl-input @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', isset($berita->tanggal) ? $berita->tanggal->format('Y-m-d') : now()->format('Y-m-d')) }}"
                    required>
                @error('tanggal')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="cl-field" id="fieldLokasi">
            <label for="lokasi" class="cl-label">Lokasi <span class="cl-sub">(khusus agenda)</span></label>
            <input type="text" name="lokasi" id="lokasi" class="cl-input @error('lokasi') is-invalid @enderror"
                value="{{ old('lokasi', $berita->lokasi ?? '') }}" maxlength="150"
                placeholder="Contoh: Aula Sekolah">
            @error('lokasi')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-field">
            <label for="ringkasan" class="cl-label">Ringkasan <span class="cl-sub">(tampil di kartu, maks. 300 karakter)</span></label>
            <textarea name="ringkasan" id="ringkasan" rows="2" class="cl-input @error('ringkasan') is-invalid @enderror"
                maxlength="300" placeholder="Satu atau dua kalimat ringkas tentang isi.">{{ old('ringkasan', $berita->ringkasan ?? '') }}</textarea>
            @error('ringkasan')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-field">
            <label for="isi" class="cl-label">Isi</label>
            <textarea name="isi" id="isi" rows="10" class="cl-input @error('isi') is-invalid @enderror" required
                placeholder="Tulis isi berita atau detail agenda di sini.">{{ old('isi', $berita->isi ?? '') }}</textarea>
            <small class="cl-field-hint">Baris baru akan dipertahankan saat ditampilkan di situs publik.</small>
            @error('isi')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="cl-field mb-0">
            <label class="d-flex align-items-center gap-2" for="is_published">
                <input type="checkbox" name="is_published" id="is_published" value="1"
                    {{ old('is_published', $berita->is_published ?? true) ? 'checked' : '' }}>
                <span class="cl-v">Tayangkan di situs publik</span>
            </label>
            <small class="cl-field-hint">Jika dimatikan, konten disimpan sebagai draf dan tidak bisa dibuka publik.</small>
        </div>

        <div class="cl-form-aksi">
            <a href="{{ route('admin.berita.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
            <button type="submit" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-paper-plane"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Publikasikan' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        // lokasi hanya relevan untuk agenda; sembunyikan saat jenis = berita
        (function () {
            var kategori = document.getElementById('kategori');
            var field = document.getElementById('fieldLokasi');
            if (!kategori || !field) return;

            function atur() {
                field.style.display = kategori.value === 'agenda' ? '' : 'none';
            }
            kategori.addEventListener('change', atur);
            atur();
        })();
    </script>
@endpush
