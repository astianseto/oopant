{{-- ===========================
     VIEW: home.blade.php
     Halaman Beranda
=========================== --}}

@extends('layouts.app', ['title' => 'Beranda - Yayasan OPANT'])

@section('content')

    {{-- Section 1: Hero Banner --}}
    @include('partials.hero')

    {{-- Section 2: Tentang Kami --}}
    @include('partials.tentang-kami')

    {{-- Section 3: Program Kami --}}
    @include('partials.program')

    {{-- Section 4: Dampak Kami --}}
    @include('partials.dampak')

    {{-- Section 5: Berita Terbaru --}}
    @include('partials.berita')

    {{-- Section 6: Cerita dari Ngata Toro --}}
    @include('partials.cerita')

@endsection