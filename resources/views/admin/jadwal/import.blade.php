@extends('layout.app')

@section('title', 'Import Jadwal')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Import Jadwal dari Excel</h2>
            <p class="cl-sub mb-0">Masukkan jadwal satu kelas sekaligus dari satu file. Unduh template, isi, lalu unggah.</p>
        </div>
        <a href="{{ route('admin.jadwal.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    {{-- hasil import: baris yang gagal dilaporkan satu per satu --}}
    @if (Session::get('importErrors'))
        <div class="cl-panel p-0 overflow-hidden mb-4">
            <div class="cl-rekap">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-triangle-exclamation" style="color: var(--cl-amber);"></i>
                    <strong style="font-family: var(--cl-font-ui); font-size: 13px;">Baris yang dilewati</strong>
                </div>
                <ul class="cl-tips mb-0">
                    @foreach (Session::get('importErrors') as $salah)
                        <li><i class="fa-solid fa-xmark" style="color: var(--cl-danger-text);"></i><span>{{ $salah }}</span></li>
                    @endforeach
                </ul>
                <small class="cl-field-hint">Perbaiki baris-baris di atas di file Excel, lalu unggah ulang. Jadwal yang tadi sudah berhasil tidak dibuat dua kali (akan dilaporkan sebagai "sudah ada").</small>
            </div>
        </div>
    @endif

    <div class="row g-3">
        {{-- kiri: unduh template + unggah file --}}
        <div class="col-lg-7">
            <div class="cl-form-card h-100">
                <div class="cl-sub-header">
                    <span class="no">1</span><strong>Unduh Template</strong>
                </div>
                <div class="cl-info-card cl-petunjuk mb-4">
                    <span class="ic-ico i-blue"><i class="fa-solid fa-file-excel"></i></span>
                    <div class="ic-text">
                        <div class="cl-v mb-1">template-import-jadwal.xlsx</div>
                        <div class="cl-desc">Sudah berisi judul kolom dan 2 baris contoh. Hapus baris contoh, ganti dengan jadwal asli.</div>
                        <a href="{{ route('admin.jadwal.import.template') }}" class="cl-btn cl-btn-sm cl-btn-blue mt-2">
                            <i class="fa-solid fa-download"></i>Unduh Template
                        </a>
                    </div>
                </div>

                <div class="cl-sub-header">
                    <span class="no">2</span><strong>Unggah File yang Sudah Diisi</strong>
                </div>

                {{-- pake enctype supaya bisa mengupload file --}}
                <form action="{{ route('admin.jadwal.import.store') }}" method="POST" enctype="multipart/form-data" id="formImport" novalidate>
                    @csrf

                    <div class="cl-field">
                        <span class="cl-label">File Excel <small>xlsx, xls, atau csv · maksimal 5 MB</small></span>
                        <div class="cl-dropzone-wrap">
                            <label class="cl-dropzone @error('file') is-invalid @enderror" for="file" id="zonaFile">
                                <i class="fa-solid fa-cloud-arrow-up cl-dropzone-ico"></i>
                                <div><strong>Pilih file</strong> atau seret ke sini</div>
                                <small>Baris 1 adalah judul kolom dan akan dilewati otomatis</small>
                            </label>
                            <input type="file" name="file" id="file" class="visually-hidden" accept=".xlsx,.xls,.csv" required>
                        </div>
                        <div class="cl-dropzone-file d-none" id="fileInfo"><i class="fa-solid fa-paperclip"></i><span></span></div>
                        @error('file')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="cl-form-aksi">
                        <button type="submit" class="cl-btn cl-btn-lg">
                            <i class="fa-solid fa-file-import"></i>Mulai Import
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- kanan: ketentuan tiap kolom --}}
        <div class="col-lg-5">
            <div class="cl-panel cl-sticky-top">
                <h2 class="cl-h2 mb-3">Ketentuan Kolom</h2>
                <div class="table-responsive">
                    <table class="cl-table cl-table-padat">
                        <thead>
                            <tr>
                                <th>Kolom</th>
                                <th>Isi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="text-nowrap">nama_kelas</td><td>Wajib. Harus sama persis dengan nama kelas di menu Kelas (mis. PPLG XI-1).</td></tr>
                            <tr><td class="text-nowrap">nama_mapel</td><td>Wajib. Harus sama persis dengan nama mapel di menu Mata Pelajaran.</td></tr>
                            <tr><td class="text-nowrap">hari</td><td>Wajib. Isi Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, atau Minggu.</td></tr>
                            <tr><td class="text-nowrap">jam_mulai</td><td>Wajib. Format HH:MM 24 jam, contoh <strong>07:30</strong>.</td></tr>
                            <tr><td class="text-nowrap">jam_selesai</td><td>Wajib. Format HH:MM dan harus setelah jam mulai, contoh <strong>09:30</strong>.</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="cl-alert cl-alert-warn mt-3 mb-0">
                    <i class="fa-solid fa-circle-info"></i>Jadwal dengan kelas, mapel, hari, dan jam mulai yang sama tidak dibuat dua kali. Baris tidak valid dilewati dan dilaporkan, baris lain tetap diimport.
                </div>
            </div>
        </div>
    </div>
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
            $('#file').on('change', function() { tampilBerkas(this); });
            pasangDropzone('zonaFile');
        });
    </script>
@endpush
