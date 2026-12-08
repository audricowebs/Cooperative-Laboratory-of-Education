{{-- form tambah & edit karya (dipakai bersama). $karya bernilai null saat menambah karya baru --}}
@php
    $sedangEdit = ! empty($karya->id);
    $saya = Auth::user();
    // sampul pratinjau awal saat edit mengikuti berkas yang sekarang
    $ekstensiLama = $sedangEdit && $karya->berkas ? strtolower(pathinfo(parse_url($karya->berkas, PHP_URL_PATH), PATHINFO_EXTENSION)) : '';
    $gambarLama = in_array($ekstensiLama, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    $ikonLama = ['mp4' => 'fa-video', 'mov' => 'fa-video', 'avi' => 'fa-video', 'webm' => 'fa-video'];
    $ikonAwal = $gambarLama ? 'fa-image' : ($ikonLama[$ekstensiLama] ?? ($ekstensiLama !== '' ? 'fa-file-lines' : 'fa-palette'));
    $labelAwal = ['fa-image' => 'Foto', 'fa-video' => 'Video', 'fa-file-lines' => 'Dokumen', 'fa-palette' => 'Deskripsi'];
@endphp

<div class="cl-page-head">
    <div>
        <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Karya' : 'Tambah Karya' }}</h2>
        <p class="cl-sub mb-0">
            {{ $sedangEdit ? 'Perbaiki judul, deskripsi, tautan, atau ganti berkas karyamu.' : 'Pamerkan karya terbaikmu. Kartu di kanan adalah pratinjau tampilannya di galeri.' }}
        </p>
    </div>
    <a href="{{ $sedangEdit ? route('murid.karya.show', $karya->id) : route('murid.karya.index') }}" class="cl-btn-outline">
        <i class="fa-solid fa-arrow-left"></i>Kembali
    </a>
</div>

{{-- pake enctype supaya bisa mengupload file (foto, video, dokumen) --}}
<form action="{{ $sedangEdit ? route('murid.karya.update', $karya->id) : route('murid.karya.store') }}" method="POST"
    enctype="multipart/form-data" class="row g-3" novalidate>
    @csrf
    @if ($sedangEdit)
        @method('PUT')
    @endif

    <div class="col-lg-7">
        <div class="cl-form-card h-100">
            <div class="cl-field">
                <label for="judul" class="cl-label">Judul Karya</label>
                <input type="text" name="judul" id="judul" class="cl-input @error('judul') is-invalid @enderror"
                    value="{{ old('judul', $karya->judul ?? '') }}" maxlength="255" required placeholder="Contoh: Poster Kampanye Hemat Air">
                @error('judul')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="cl-field">
                <label for="tautan" class="cl-label">Tautan Karya <small>opsional</small></label>
                <div class="cl-input-ico">
                    <i class="fa-solid fa-link"></i>
                    <input type="text" name="tautan" id="tautan" class="cl-input @error('tautan') is-invalid @enderror"
                        placeholder="Link gdrive, canva, git, maupun website (diawali https://)" value="{{ old('tautan', $karya->tautan ?? '') }}">
                </div>
                @error('tautan')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="cl-field">
                <span class="cl-label">Berkas Karya <small>{{ $sedangEdit ? 'opsional, kosongkan kalau tidak diganti' : 'opsional' }}</small></span>
                @if ($sedangEdit && $karya->berkas)
                    <div class="cl-dropzone-file" style="margin-top: 0; margin-bottom: 8px;">
                        <i class="fa-solid fa-paperclip"></i>
                        <span>Berkas sekarang: {{ basename(parse_url($karya->berkas, PHP_URL_PATH)) }}</span>
                    </div>
                @endif
                <div class="cl-dropzone-wrap">
                    <label class="cl-dropzone @error('berkas') is-invalid @enderror" for="berkas" id="zonaBerkas">
                        <i class="fa-solid fa-cloud-arrow-up cl-dropzone-ico"></i>
                        <div><strong>{{ $sedangEdit ? 'Ganti berkas' : 'Pilih berkas' }}</strong> atau seret ke sini</div>
                        <small>Foto, video, atau dokumen · maksimal 20 MB. Kalau foto, fotonya jadi sampul kartu di galeri.</small>
                    </label>
                    <input type="file" name="berkas" id="berkas" class="visually-hidden">
                </div>
                <div class="cl-dropzone-file d-none" id="berkasInfo"><i class="fa-solid fa-paperclip"></i><span></span></div>
                @error('berkas')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="cl-field mb-0">
                <label for="deskripsi" class="cl-label">Deskripsi Karya</label>
                <textarea name="deskripsi" id="deskripsi" rows="5" class="cl-input @error('deskripsi') is-invalid @enderror" required
                    placeholder="Ceritakan apa karyamu, bagaimana proses membuatnya, dan aplikasi yang dipakai.">{{ old('deskripsi', $karya->deskripsi ?? '') }}</textarea>
                @error('deskripsi')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="cl-form-aksi">
                <a href="{{ $sedangEdit ? route('murid.karya.show', $karya->id) : route('murid.karya.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
                <button type="submit" class="cl-btn cl-btn-lg">
                    <i class="fa-solid fa-paper-plane"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Publikasikan Karya' }}
                </button>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="cl-sticky-top">
            {{-- pratinjau live: ikut berubah saat judul / deskripsi / berkas diisi --}}
            <div class="cl-k mb-2">Pratinjau Kartu di Galeri</div>
            <article class="cl-task cl-karya" style="cursor: default;">
                <div class="cl-karya-sampul cl-sampul-{{ ($karya->id ?? 0) % 5 }}">
                    <img id="pratinjauImg" class="{{ $gambarLama ? '' : 'd-none' }}" src="{{ $gambarLama ? $karya->berkasUrl() : '' }}" alt="">
                    <i class="fa-solid {{ $ikonAwal }} cl-karya-sampul-ico {{ $gambarLama ? 'd-none' : '' }}" id="pratinjauIkon"></i>
                    <span class="cl-karya-jenis" id="pratinjauJenis"><i class="fa-solid {{ $ikonAwal }}"></i>{{ $labelAwal[$ikonAwal] }}</span>
                    <span class="cl-karya-nilai">
                        @if ($sedangEdit && $karya->apresiasi->count())
                            <i class="fa-solid fa-star"></i>{{ number_format((float) $karya->apresiasi->avg('rating'), 1) }}<small>({{ $karya->apresiasi->count() }})</small>
                        @else
                            <i class="fa-regular fa-star"></i>Baru
                        @endif
                    </span>
                </div>
                <div class="cl-karya-badan">
                    <h3 class="cl-h3-karya"><span class="cl-h-card" id="pratinjauJudul">{{ old('judul', $karya->judul ?? '') ?: 'Judul karyamu' }}</span></h3>
                    <div class="cl-desc"><div class="cl-clamp" id="pratinjauDeskripsi">{{ old('deskripsi', $karya->deskripsi ?? '') ?: 'Deskripsi singkat karya akan tampil di sini.' }}</div></div>
                    <div class="cl-karya-footer">
                        <span class="cl-orang">
                            @include('karya._avatar', ['orang' => $saya])
                            <span class="cl-orang-nama">{{ $saya->nama_lengkap }}</span>
                        </span>
                        <span class="cl-btn cl-btn-sm cl-btn-blue ms-auto">Lihat Karya</span>
                    </div>
                </div>
            </article>

            <div class="cl-panel mt-3">
                <h2 class="cl-h2 mb-3">Biar Karyamu Menonjol</h2>
                <ul class="cl-tips">
                    <li><i class="fa-solid fa-heading"></i><span>Pakai judul yang jelas, misalnya <strong>Aplikasi Kasir Sederhana</strong>, bukan cuma "tugas".</span></li>
                    <li><i class="fa-solid fa-image"></i><span>Unggah foto karya (jpg, png, webp). Fotonya jadi sampul kartu, jadi makin gampang dilihat orang.</span></li>
                    <li><i class="fa-solid fa-link"></i><span>Karya online seperti Canva, Figma, atau GitHub cukup dilampirkan tautannya.</span></li>
                    <li><i class="fa-solid fa-align-left"></i><span>Ceritakan apa karyanya, bagaimana prosesnya, dan aplikasi yang dipakai.</span></li>
                </ul>
            </div>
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

        // ganti sampul pratinjau sesuai jenis berkas
        function gantiSampul(ikon, label, gambar) {
            $('#pratinjauIkon').attr('class', 'fa-solid ' + ikon + ' cl-karya-sampul-ico' + (gambar ? ' d-none' : ''));
            $('#pratinjauJenis').html('<i class="fa-solid ' + ikon + '"></i>' + label);
        }

        // sampul pratinjau mengikuti berkas yang dipilih
        function pratinjauSampul(input) {
            var file = input.files && input.files[0] ? input.files[0] : null;
            var ikonAwal = '{{ $ikonAwal }}';
            var labelAwal = '{{ $labelAwal[$ikonAwal] }}';
            if (!file) {
                @if ($gambarLama)
                $('#pratinjauImg').attr('src', '{{ $karya->berkasUrl() }}').removeClass('d-none');
                @else
                $('#pratinjauImg').addClass('d-none').attr('src', '');
                @endif
                gantiSampul(ikonAwal, labelAwal, {{ $gambarLama ? 'true' : 'false' }});
                return;
            }
            var ekstensi = file.name.split('.').pop().toLowerCase();
            var jenis = { jpg: 'fa-image', jpeg: 'fa-image', png: 'fa-image', gif: 'fa-image', webp: 'fa-image', mp4: 'fa-video', mov: 'fa-video', avi: 'fa-video', webm: 'fa-video' };
            var label = { 'fa-image': 'Foto', 'fa-video': 'Video', 'fa-file-lines': 'Dokumen' };
            var ikon = jenis[ekstensi] || 'fa-file-lines';

            if (ikon === 'fa-image') {
                var pembaca = new FileReader();
                pembaca.onload = function(e) {
                    $('#pratinjauImg').attr('src', e.target.result).removeClass('d-none');
                };
                pembaca.readAsDataURL(file);
            } else {
                $('#pratinjauImg').addClass('d-none').attr('src', '');
            }
            gantiSampul(ikon, label[ikon], ikon === 'fa-image');
        }

        $(function() {
            $('#judul').on('input', function() {
                $('#pratinjauJudul').text(this.value.trim() || 'Judul karyamu');
            });
            $('#deskripsi').on('input', function() {
                $('#pratinjauDeskripsi').text(this.value.trim() || 'Deskripsi singkat karya akan tampil di sini.');
            });
            $('#berkas').on('change', function() {
                tampilBerkas(this);
                pratinjauSampul(this);
            });
            pasangDropzone('zonaBerkas');
        });
    </script>
@endpush
