{{-- form kumpul & revisi pengumpulan (dipakai bersama). $pengumpulan bernilai null saat kumpul pertama --}}
@php $sedangRevisi = ! empty($pengumpulan->id); @endphp

<div class="cl-page-head">
    <div>
        <h2 class="cl-h2">{{ $sedangRevisi ? 'Revisi Pengumpulan' : 'Kumpul Tugas' }}</h2>
        <p class="cl-sub mb-0">
            {{ $sedangRevisi ? 'Perbaiki link, berkas, atau catatan pengumpulanmu. Masih bisa selama belum dinilai guru.' : 'Kerjakan tugasnya dulu, lalu masukkan link atau unggah berkasnya di sini.' }}
        </p>
    </div>
    <a href="{{ $sedangRevisi ? route('murid.tugas.show', $tugas->id) : route('murid.tugas.index') }}" class="cl-btn-outline">
        <i class="fa-solid fa-arrow-left"></i>Kembali
    </a>
</div>

@if ($sedangRevisi && $pengumpulan->catatan_guru)
    <div class="cl-alert cl-alert-danger mb-4">
        <i class="fa-solid fa-rotate-left"></i>
        <div>
            <strong>Catatan Revisi dari Guru:</strong>
            <div class="mt-1">{!! nl2br(e($pengumpulan->catatan_guru)) !!}</div>
        </div>
    </div>
@endif

@if ($sedangRevisi && now()->gt($tugas->tenggat))
    <div class="cl-alert cl-alert-warn mb-4">
        <i class="fa-solid fa-circle-info"></i>
        <span>Tenggat sudah lewat, tapi revisi tetap bisa dilakukan. Versi pengumpulan sebelumnya tetap tersimpan di riwayat.</span>
    </div>
@endif

{{-- pake enctype supaya bisa mengupload file (foto, video, dokumen) --}}
<form action="{{ $sedangRevisi ? route('murid.pengumpulan.update', $pengumpulan->id) : route('murid.pengumpulan.store', $tugas->id) }}"
    method="POST" enctype="multipart/form-data" class="row g-3" novalidate>
    @csrf
    @if ($sedangRevisi)
        @method('PUT')
    @endif

    {{-- kiri: isian pengumpulan --}}
    <div class="col-lg-7">
        <div class="cl-form-card h-100">
            <div class="cl-field">
                <label for="link_tugas" class="cl-label">Link Tugas <small>opsional</small></label>
                <div class="cl-input-ico">
                    <i class="fa-solid fa-link"></i>
                    <input type="text" name="link_tugas" id="link_tugas" class="cl-input @error('link_tugas') is-invalid @enderror"
                        placeholder="Paste link gdrive, canva, dll (diawali https://)" value="{{ old('link_tugas', $pengumpulan->link_tugas ?? '') }}">
                </div>
                @error('link_tugas')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="cl-field">
                <span class="cl-label">Berkas Tugas <small>{{ $sedangRevisi ? 'kosongkan kalau tidak diganti' : 'opsional' }}</small></span>
                @if ($sedangRevisi && $pengumpulan->berkas)
                    <div class="cl-dropzone-file" style="margin-top: 0; margin-bottom: 8px;">
                        <i class="fa-solid fa-paperclip"></i>
                        <span>Berkas sekarang: {{ basename(parse_url($pengumpulan->berkas, PHP_URL_PATH)) }}</span>
                    </div>
                @endif
                <div class="cl-dropzone-wrap">
                    <label class="cl-dropzone @error('berkas') is-invalid @enderror" for="berkas" id="zonaBerkas">
                        <i class="fa-solid fa-cloud-arrow-up cl-dropzone-ico"></i>
                        <div><strong>{{ $sedangRevisi ? 'Ganti berkas' : 'Pilih berkas' }}</strong> atau seret ke sini</div>
                        <small>Foto, video, atau dokumen · maksimal 20 MB</small>
                    </label>
                    <input type="file" name="berkas" id="berkas" class="visually-hidden">
                </div>
                <div class="cl-dropzone-file d-none" id="berkasInfo"><i class="fa-solid fa-paperclip"></i><span></span></div>
                @error('berkas')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="cl-field mb-0">
                <label for="catatan_siswa" class="cl-label">Catatan untuk guru <small>opsional</small></label>
                <textarea name="catatan_siswa" id="catatan_siswa" rows="4" class="cl-input @error('catatan_siswa') is-invalid @enderror"
                    placeholder="Contoh: bagian yang menurutmu paling menarik, atau hal yang ingin ditanyakan ke guru.">{{ old('catatan_siswa', $pengumpulan->catatan_siswa ?? '') }}</textarea>
                @error('catatan_siswa')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="cl-form-aksi">
                <a href="{{ $sedangRevisi ? route('murid.tugas.show', $tugas->id) : route('murid.tugas.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
                <button type="submit" class="cl-btn cl-btn-lg">
                    <i class="fa-solid fa-paper-plane"></i>{{ $sedangRevisi ? 'Simpan Revisi' : 'Kumpulkan Tugas' }}
                </button>
            </div>
        </div>
    </div>

    {{-- kanan: ringkasan tugas --}}
    <div class="col-lg-5">
        <div class="cl-panel cl-sticky-top">
            <div class="cl-k mb-2">Tugas yang dikumpulkan</div>
            <h2 class="cl-h2 mb-2">{{ $tugas->judul }}</h2>
            <div class="cl-task-meta">
                <span class="cl-tag cl-tag-mapel">{{ $tugas->mapel->nama_mapel }}</span>
                <span class="cl-tag {{ $tugas->jenis == 'Kelompok' ? 'cl-tag-kelompok' : 'cl-tag-individu' }}">{{ $tugas->jenis }}</span>
            </div>

            <div class="cl-info-list">
                <div>
                    <i class="fa-solid fa-user"></i>
                    <div><span>Guru</span><strong>{{ $tugas->guru->nama_lengkap }}</strong></div>
                </div>
                <div>
                    <i class="fa-regular fa-clock"></i>
                    <div><span>Tenggat</span><strong>{{ $tugas->tenggat->translatedFormat('l, d F Y, H:i') }}</strong></div>
                </div>
            </div>

            @if (now()->gt($tugas->tenggat) && ! $sedangRevisi)
                <div class="cl-alert cl-alert-warn mt-3">
                    <i class="fa-solid fa-triangle-exclamation"></i>Tenggat sudah lewat. Tugas masih bisa dikumpulkan.
                </div>
            @endif

            <div class="cl-k mt-4 mb-1">Deskripsi</div>
            <div class="cl-desc">{!! nl2br(e($tugas->deskripsi)) !!}</div>
        </div>
    </div>
</form>

@push('scripts')
    <script>
        // tampilkan nama + ukuran berkas yang sudah dipilih
        function tampilBerkas(input) {
            var file = input.files && input.files[0] ? input.files[0] : null;
            var $info = $('#' + input.id + 'Info');
            var $zona = $('#' + input.id).prev('.cl-dropzone');
            if (!file) {
                $info.addClass('d-none');
                $zona.removeClass('has-file');
                return;
            }
            var ukuran = file.size >= 1048576
                ? (file.size / 1048576).toFixed(1) + ' MB'
                : Math.max(1, Math.ceil(file.size / 1024)) + ' KB';
            $info.removeClass('d-none').find('span').text(file.name + ' · ' + ukuran);
            $zona.addClass('has-file');
        }

        // berkas bisa diseret langsung ke kotak unggah
        function pasangDropzone(idZona) {
            $('#' + idZona)
                .on('dragover', function(e) { e.preventDefault(); $(this).addClass('dragover'); })
                .on('dragleave', function() { $(this).removeClass('dragover'); })
                .on('drop', function(e) {
                    e.preventDefault();
                    $(this).removeClass('dragover');
                    var berkas = e.originalEvent.dataTransfer.files;
                    if (!berkas.length) return;
                    var input = document.getElementById(this.htmlFor);
                    input.files = berkas;
                    $(input).trigger('change');
                });
        }

        $(function() {
            $('#berkas').on('change', function() { tampilBerkas(this); });
            pasangDropzone('zonaBerkas');
        });
    </script>
@endpush
