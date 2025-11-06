{{-- resources/views/content/halaman.blade.php --}}

@extends('layout.layout') {{-- Mewarisi dari resources/views/layout/layout.blade.php --}}

{{-- Mengisi bagian title di Layout --}}
@section('title', $title) 

{{-- Mengisi bagian sidebar di Layout --}}
@section('sidebar')
    <ul>
        <li>React</li>
        <li>Next JS</li>
        <li>Laravel</li>
        <li>PHP</li>
        @parent 
        {{-- @parent digunakan untuk menambahkan konten ini setelah konten bawaan di master layout (jika ada) --}}
    </ul>
@endsection

{{-- Mengisi bagian content di Layout --}}
@section('content')
    <p>{{ $content }}</p>
@stop {{-- @stop sama dengan @endsection --}}