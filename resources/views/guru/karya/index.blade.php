@extends('layout.app')

@section('title', 'Galeri Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    {{-- guru hanya melihat karya murid, tidak punya tombol tambah --}}
    @include('karya._halaman', ['ruteDetail' => 'guru.karya.show', 'pesanKosong' => 'Belum ada karya yang dipamerkan murid.'])
@endsection
