@extends('layout.app')

@section('title', 'Laporan Pribadi')
@section('page-title', 'Laporan Pribadi')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Buat Laporan Pribadi</h2>
            <p class="cl-sub mb-0">Laporanmu hanya dibaca oleh guru yang kamu pilih.</p>
        </div>
        <a href="{{ route('beranda') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    {{-- peringatan panduan laporan --}}
    <div class="cl-alert cl-alert-warn mb-4">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span><strong>Mohon baca Panduan Laporan Pribadi</strong> terlebih dahulu sebelum mengisi dan mengirim laporan ini.</span>
    </div>

    {{-- pake enctype supaya bisa mengupload gambar bukti --}}
    <form action="{{ route('murid.laporan.store') }}" method="POST" enctype="multipart/form-data" class="row g-3" novalidate>
        @csrf

        <div class="col-lg-7">
            <div class="cl-form-card h-100">
                {{-- guru penerima: chips mata pelajaran (Figma: MTK, B.InDo, ..., BK) --}}
                <div class="cl-field">
                    <label class="cl-label">Pilih Guru Penerima</label>
                    <div class="cl-chips">
                        @foreach ($daftarGuru as $guru)
                            <label class="cl-chip">
                                <input type="radio" name="guru_id" value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'checked' : '' }}>
                                <span>
                                    {{ $guru->nama_lengkap }}
                                    <small style="display: block; font-weight: 500; opacity: .8;">{{ $guru->mapelList->pluck('nama_mapel')->implode(', ') ?: 'Guru BK' }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('guru_id')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- jenis masalah: teks bebas sesuai Figma --}}
                <div class="cl-field">
                    <label for="jenis_masalah" class="cl-label">Jenis masalah</label>
                    <div class="cl-input-ico">
                        <i class="fa-solid fa-flag"></i>
                        <input type="text" name="jenis_masalah" id="jenis_masalah" class="cl-input @error('jenis_masalah') is-invalid @enderror"
                            placeholder="Masalah apa yang ingin kamu laporkan?" value="{{ old('jenis_masalah') }}" maxlength="255">
                    </div>
                    @error('jenis_masalah')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-field">
                    <label for="deskripsi" class="cl-label">Deskripsi Laporan</label>
                    <textarea name="deskripsi" id="deskripsi" rows="6" class="cl-input @error('deskripsi') is-invalid @enderror"
                        placeholder="Ceritakan kejadiannya: jam, tanggal, tempat, dan apa yang terjadi.">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="cl-field">
                            <label for="telp_pelapor" class="cl-label">Nomor Telepon Anda</label>
                            <div class="cl-input-ico">
                                <i class="fa-solid fa-phone"></i>
                                <input type="text" name="telp_pelapor" id="telp_pelapor" class="cl-input @error('telp_pelapor') is-invalid @enderror"
                                    placeholder="0xx-xxxx-xxxx" value="{{ old('telp_pelapor') }}" maxlength="25">
                            </div>
                            @error('telp_pelapor')
                                <small class="cl-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="cl-field mb-0">
                    <span class="cl-label">Bukti <small>opsional, berupa gambar</small></span>
                    <div class="cl-dropzone-wrap">
                        <label class="cl-dropzone @error('bukti_png') is-invalid @enderror" for="bukti_png" id="zonaBukti">
                            <i class="fa-solid fa-cloud-arrow-up cl-dropzone-ico"></i>
                            <div><strong>Pilih gambar</strong> atau seret ke sini</div>
                            <small>PNG, JPG, JPEG, atau WEBP · maksimal 20 MB</small>
                        </label>
                        <input type="file" name="bukti_png" id="bukti_png" class="visually-hidden">
                    </div>
                    <div class="cl-dropzone-file d-none" id="bukti_pngInfo"><i class="fa-solid fa-paperclip"></i><span></span></div>
                    <img id="buktiPratinjau" class="cl-pratinjau-bukti d-none" alt="Pratinjau bukti">
                    @error('bukti_png')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-form-aksi">
                    {{-- tombol Kirim + ikon pesawat sesuai Figma --}}
                    <button type="submit" class="cl-btn cl-btn-amber cl-btn-lg">
                        <i class="fa-solid fa-paper-plane"></i>Kirim Laporan
                    </button>
                </div>
            </div>
        </div>

        {{-- kanan: Panduan Laporan Pribadi --}}
        <div class="col-lg-5">
            @include('laporan._panduan', ['untukGuru' => false])
        </div>
    </form>
@endsection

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
            // pratinjau gambar bukti yang dipilih
            $('#bukti_png').on('change', function() {
                tampilBerkas(this);
                var file = this.files && this.files[0] ? this.files[0] : null;
                if (file && /^image\//.test(file.type)) {
                    var pembaca = new FileReader();
                    pembaca.onload = function(e) {
                        $('#buktiPratinjau').attr('src', e.target.result).removeClass('d-none');
                    };
                    pembaca.readAsDataURL(file);
                } else {
                    $('#buktiPratinjau').addClass('d-none').attr('src', '');
                }
            });
            pasangDropzone('zonaBukti');
        });
    </script>
@endpush
