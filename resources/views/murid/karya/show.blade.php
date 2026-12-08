@extends('layout.app')

@section('title', 'Detail Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    {{-- aturan: tidak boleh memberi apresiasi pada karya sendiri, satu kali per user --}}
    @include('karya._detail', ['ruteKembali' => 'murid.karya.index'])
@endsection
