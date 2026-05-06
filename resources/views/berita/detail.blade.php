{{-- ===========================
     VIEW: berita/detail.blade.php
     Halaman Detail Berita (dari database)
=========================== --}}

@extends('layouts.app', ['title' => $berita->judul . ' - OPANT'])

@section('content')

    <div class="max-w-4xl mx-auto px-6 py-14">

        {{-- Breadcrumb --}}
        <div class="text-sm text-stone-400 mb-8 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-stone-600">
                <i class="fas fa-home"></i> Beranda
            </a>
            <span>/</span>
            <a href="{{ route('berita') }}" class="hover:text-stone-600">Berita</a>
            <span>/</span>
            <span class="text-stone-600 line-clamp-1">{{ $berita->judul }}</span>
        </div>

        {{-- Kategori --}}
        <span class="inline-block text-xs font-semibold bg-green-100 text-green-700
                     px-3 py-1 rounded-full mb-4">
            {{ $berita->kategori }}
        </span>

        {{-- Judul --}}
        <h1 class="text-3xl font-bold text-stone-800 leading-snug mb-4">
            {{ $berita->judul }}
        </h1>

        {{-- Meta --}}
        <div class="flex items-center gap-4 text-sm text-stone-400 mb-8">
            <span class="flex items-center gap-1">
                <i class="fas fa-calendar-alt"></i> {{ $berita->tanggal }}
            </span>
            <span class="flex items-center gap-1">
                <i class="fas fa-user"></i> {{ $berita->penulis }}
            </span>
        </div>

        {{-- Gambar Utama --}}
        <div class="h-80 bg-stone-200 rounded-xl overflow-hidden mb-10">
            <img src="{{ $berita->gambar_url }}"
                 alt="{{ $berita->judul }}"
                 class="w-full h-full object-cover">
        </div>

        {{-- Isi Berita --}}
        <div class="prose prose-stone max-w-none text-stone-600 leading-relaxed">
            {!! $berita->isi !!}
        </div>

        {{-- Divider --}}
        <div class="border-t border-stone-200 my-10"></div>

        {{-- Share + Kembali --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('berita') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-green-700 hover:text-green-600">
                <i class="fas fa-arrow-left"></i> Kembali ke Berita
            </a>
            <div class="flex items-center gap-3 text-stone-400">
                <span class="text-sm">Bagikan:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                   target="_blank" class="hover:text-blue-600 transition">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($berita->judul) }}"
                   target="_blank" class="hover:text-sky-500 transition">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="https://wa.me/?text={{ urlencode($berita->judul . ' ' . request()->url()) }}"
                   target="_blank" class="hover:text-green-500 transition">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>

        {{-- Berita Terkait --}}
        @if($terkait->isNotEmpty())
        <div class="mt-14">
            <h2 class="text-xl font-bold text-stone-800 mb-6">Berita Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($terkait as $item)
                <a href="{{ route('berita.detail', $item->slug) }}"
                   class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition block">
                    <div class="h-36 overflow-hidden bg-stone-200">
                        <img src="{{ $item->gambar_url }}"
                             alt="{{ $item->judul }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-stone-800 text-xs leading-snug
                                   group-hover:text-green-700 transition line-clamp-2">
                            {{ $item->judul }}
                        </h3>
                        <p class="text-xs text-stone-400 mt-2">{{ $item->tanggal }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>

@endsection
