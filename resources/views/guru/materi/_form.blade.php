{{-- form tambah/edit materi. $materi = null berarti mode tambah --}}
@php $sedangEdit = ! is_null($materi); @endphp

<form action="{{ $sedangEdit ? route('guru.materi.update', $materi->id) : route('guru.materi.store') }}"
    method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($sedangEdit)
        @method('PUT')
    @endif

    {{-- ====== 1 Informasi Materi ====== --}}
    <div class="cl-sub-header">
        <span class="no">1</span><strong>Informasi Materi</strong>
    </div>

    <div class="cl-field">
        <label class="cl-label" for="judul">Judul Materi <small>wajib</small></label>
        <input type="text" name="judul" id="judul" class="cl-input" required
            value="{{ old('judul', $materi->judul ?? '') }}"
            placeholder="misal: Modul 3 - Membuat Form dengan Bootstrap">
        @error('judul')<small class="cl-error">{{ $message }}</small>@enderror
    </div>

    <div class="cl-field">
        <label class="cl-label" for="mapel_id">Mata Pelajaran <small>wajib</small></label>
        <select name="mapel_id" id="mapel_id" class="cl-input" required>
            <option value="">Pilih mapel yang kamu ampu...</option>
            @foreach ($daftarMapelSaya as $mapelSaya)
                <option value="{{ $mapelSaya->id }}" {{ old('mapel_id', $materi->mapel_id ?? '') == $mapelSaya->id ? 'selected' : '' }}>
                    {{ $mapelSaya->nama_mapel }}
                </option>
            @endforeach
        </select>
        @error('mapel_id')<small class="cl-error">{{ $message }}</small>@enderror
    </div>

    <div class="cl-field">
        <label class="cl-label" for="deskripsi">Deskripsi <small>penjelasan singkat isi materi</small></label>
        <textarea name="deskripsi" id="deskripsi" class="cl-input" rows="3"
            placeholder="misal: Materi mencakup struktur form, validasi, dan styling...">{{ old('deskripsi', $materi->deskripsi ?? '') }}</textarea>
        @error('deskripsi')<small class="cl-error">{{ $message }}</small>@enderror
    </div>

    {{-- ====== 2 Berkas & Tautan ====== --}}
    <div class="cl-sub-header">
        <span class="no">2</span><strong>Berkas &amp; Tautan</strong>
    </div>

    <div class="cl-field">
        <span class="cl-label">Berkas Materi <small>pdf, word, powerpoint, gambar, atau video · maksimal 20 MB</small></span>
        <div class="cl-dropzone-wrap">
            <label class="cl-dropzone @error('berkas') is-invalid @enderror" for="berkas" id="zonaBerkas">
                <i class="fa-solid fa-cloud-arrow-up cl-dropzone-ico"></i>
                <div><strong>Pilih berkas</strong> atau seret ke sini</div>
                <small>{{ $sedangEdit && $materi->berkas ? 'Kosongkan untuk memakai berkas lama: ' . basename(parse_url($materi->berkas, PHP_URL_PATH)) : 'Isi berkas atau tautan, minimal salah satu' }}</small>
            </label>
            <input type="file" name="berkas" id="berkas" class="visually-hidden"
                accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.webp,.mp4">
        </div>
        <div class="cl-dropzone-file d-none" id="berkasInfo"><i class="fa-solid fa-paperclip"></i><span></span></div>
        @error('berkas')<small class="cl-error">{{ $message }}</small>@enderror
    </div>

    <div class="cl-field">
        <label class="cl-label" for="tautan">Tautan Materi <small>misal Google Drive, YouTube, atau Canva</small></label>
        <input type="url" name="tautan" id="tautan" class="cl-input"
            value="{{ old('tautan', $materi->tautan ?? '') }}"
            placeholder="https://...">
        @error('tautan')<small class="cl-error">{{ $message }}</small>@enderror
    </div>

    <div class="cl-form-aksi">
        <a href="{{ route('guru.materi.index') }}" class="cl-btn cl-btn-gray">Batal</a>
        <button type="submit" class="cl-btn cl-btn-blue">
            <i class="fa-solid fa-floppy-disk"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Tambah Materi' }}
        </button>
    </div>
</form>
