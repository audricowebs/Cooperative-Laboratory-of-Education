@extends('layout.app')

@section('title', 'Tambah Materi')
@section('page-title', 'Bank Materi')

@section('content')
    <div class="cl-form-wrap">
        <div class="cl-page-head">
            <a href="{{ route('guru.materi.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
            <span class="cl-tag"><i class="fa-solid fa-folder-open"></i>Tambah Materi</span>
        </div>

        <div class="cl-form-card">
            @include('guru.materi._form')
        </div>
    </div>
@endsection

@push('scripts')
    <script>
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
