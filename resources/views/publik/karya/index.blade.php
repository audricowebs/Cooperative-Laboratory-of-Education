@extends('layout.app')

@section('title', 'Galeri Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    {{-- tamu hanya bisa melihat; yang sudah login tetap bisa memberi apresiasi lewat halaman detail --}}
    @include('karya._halaman', ['ruteDetail' => 'karya.publik.show', 'pesanKosong' => 'Belum ada karya yang dipamerkan.'])
@endsection
