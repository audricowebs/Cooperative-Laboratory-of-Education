@extends('layout.app')

@section('title', 'Detail Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    {{-- pengunjung yang sudah login tetap bisa memberi apresiasi --}}
    @include('karya._detail', ['ruteKembali' => 'karya.publik'])
@endsection
