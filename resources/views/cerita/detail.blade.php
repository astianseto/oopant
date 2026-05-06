@extends('layouts.app', ['title' => 'Detail Cerita - OPANT'])

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-16">

        {{-- Breadcrumb --}}
        <div class="text-sm text-stone-400 mb-6">
            <a href="{{ route('home') }}" class="hover:text-stone-600">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('cerita') }}" class="hover:text-stone-600">Cerita</a>
            <span class="mx-2">/</span>
            <span class="text-stone-600">{{ $slug }}</span>
        </div>

        {{-- Konten Cerita --}}
        <h1 class="text-3xl font-bold text-stone-800 mb-4 capitalize">
            {{ str_replace('-', ' ', $slug) }}
        </h1>

        <div class="h-72 bg-stone-200 rounded-xl mb-8 overflow-hidden">
            <img src="{{ asset('images/cerita/' . $slug . '.jpg') }}"
                 alt="{{ $slug }}"
                 class="w-full h-full object-cover">
        </div>

        <div class="prose prose-stone max-w-none text-stone-600 leading-relaxed">
            <p>Konten cerita ini akan segera hadir. Kami sedang mendokumentasikan kisah nyata
               perempuan adat Ngata Toro yang berjuang menjaga hutan dan pengetahuan leluhur.</p>
        </div>

        {{-- Tombol Kembali --}}
        <div class="mt-10">
            <a href="{{ route('cerita') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-green-700 hover:text-green-600">
                &larr; Kembali ke Cerita
            </a>
        </div>

    </div>
@endsection
