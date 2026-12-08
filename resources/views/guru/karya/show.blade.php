@extends('layout.app')

@section('title', 'Detail Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    {{-- guru juga bisa memberi apresiasi (bukan karya miliknya) --}}
    @include('karya._detail', ['ruteKembali' => 'guru.karya.index'])
@endsection
