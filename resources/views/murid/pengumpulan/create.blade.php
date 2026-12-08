@extends('layout.app')

@section('title', 'Kumpul Tugas')
@section('page-title', 'Tugas-Tugas')

@section('content')
    @include('murid.pengumpulan._form', ['pengumpulan' => null])
@endsection
