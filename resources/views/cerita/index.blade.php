@extends('layouts.app', ['title' => 'Cerita - OPANT'])

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-16">
        <h1 class="text-3xl font-bold text-stone-800 mb-2">Cerita dari Ngata Toro</h1>
        <p class="text-stone-500 mb-10">Kisah nyata perempuan adat penjaga hutan dan kehidupan.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
            $cerita = [
                ['gambar' => 'images/cerita/benih-padi.jpg',    'judul' => 'Merawat Benih Padi Lokal',  'slug' => 'merawat-benih-padi-lokal'],
                ['gambar' => 'images/cerita/hutan-adat.jpg',    'judul' => 'Menjaga Hutan Adat',        'slug' => 'menjaga-hutan-adat'],
                ['gambar' => 'images/cerita/air-kehidupan.jpg', 'judul' => 'Air, Sumber Kehidupan',     'slug' => 'air-sumber-kehidupan'],
            ];
            @endphp

            @foreach ($cerita as $item)
            <a href="{{ route('cerita.detail', $item['slug']) }}"
               class="group block rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="h-52 bg-stone-200 overflow-hidden">
                    <img src="{{ asset($item['gambar']) }}"
                         alt="{{ $item['judul'] }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-4 bg-stone-50">
                    <p class="font-semibold text-stone-800 text-sm">{{ $item['judul'] }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
@endsection
