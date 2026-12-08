@extends('layout.app')

@section('title', 'Buat Pertemuan')
@section('page-title', 'Presensi')

@section('content')
    <div class="cl-form-wrap">
        <div class="cl-page-head">
            <a href="{{ route('guru.presensi.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
            <span class="cl-tag"><i class="fa-solid fa-user-check"></i>Buat Pertemuan</span>
        </div>

        <div class="cl-form-card">
            <div class="cl-sub-header">
                <span class="no">1</span><strong>Pertemuan</strong>
            </div>
            @include('guru.presensi._form')
        </div>
    </div>
@endsection
