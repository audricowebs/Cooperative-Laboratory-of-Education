@extends('layout.app')

@section('title', 'Tambah Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    @include('murid.karya._form', ['karya' => null])
@endsection
