{{-- ===========================
     VIEW: berita/index.blade.php
     Halaman Daftar Berita (dari database)
=========================== --}}

@extends('layouts.app', ['title' => 'Berita - OPANT'])

@section('content')

    <div class="text-black py-12">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-3xl font-bold mb-2">
                Berita
            </h1>
            <p class="text-black-200 text-sm">Informasi terkini seputar kegiatan dan program OPANT</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-14">

        @if($berita->isEmpty())
            <p class="text-stone-400 text-center py-20">Belum ada berita yang dipublikasikan.</p>
        @else

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            @foreach ($berita as $item)
            <a href="{{ route('berita.detail', $item->slug) }}"
               class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition block">
                <div class="h-48 overflow-hidden bg-stone-200">
                    <img src="{{ $item->gambar_url }}"
                         alt="{{ $item->judul }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-5">
                    <span class="inline-block text-xs font-semibold bg-green-100 text-green-700
                                 px-3 py-1 rounded-full mb-3">
                        {{ $item->kategori }}
                    </span>
                    <h3 class="font-bold text-stone-800 text-sm leading-snug mb-2
                               group-hover:text-green-700 transition line-clamp-2">
                        {{ $item->judul }}
                    </h3>
                    <p class="text-stone-500 text-xs leading-relaxed mb-3 line-clamp-2">
                        {{ $item->ringkasan }}
                    </p>
                    <p class="text-xs text-stone-400 flex items-center gap-1">
                        <i class="fas fa-calendar-alt"></i> {{ $item->tanggal }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="flex justify-center">
            {{ $berita->links() }}
        </div>

        @endif
    </div>

@endsection
