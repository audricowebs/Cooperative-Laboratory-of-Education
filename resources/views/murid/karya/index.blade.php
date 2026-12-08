@extends('layout.app')

@section('title', 'Galeri Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    @include('karya._halaman', ['ruteDetail' => 'murid.karya.show', 'pesanKosong' => 'Belum ada karya. Klik tombol Tambah Karya untuk memamerkan karya pertamamu.'])
@endsection
