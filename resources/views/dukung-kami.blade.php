@extends('layouts.app', ['title' => 'Dukung Kami - OPANT'])

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-16 text-center">
        <h1 class="text-3xl font-bold text-stone-800 mb-4">Dukung Gerakan Kami</h1>
        <p class="text-stone-500 mb-10 max-w-xl mx-auto">
            Bersama kita bisa menjaga hutan, melestarikan pengetahuan leluhur,
            dan memberdayakan perempuan adat Ngata Toro.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            @php
            $cara = [
                ['ikon' => '💰', 'judul' => 'Donasi',      'teks' => 'Dukung program kami dengan donasi finansial.'],
                ['ikon' => '🤝', 'judul' => 'Bermitra',    'teks' => 'Jadilah mitra organisasi atau lembaga kami.'],
                ['ikon' => '📢', 'judul' => 'Sebarkan',    'teks' => 'Bagikan cerita dan gerakan kami ke lebih banyak orang.'],
            ];
            @endphp

            @foreach ($cara as $item)
            <div class="bg-white rounded-xl p-6 shadow-sm border border-stone-100">
                <div class="text-4xl mb-3">{{ $item['ikon'] }}</div>
                <h2 class="font-bold text-stone-800 mb-2">{{ $item['judul'] }}</h2>
                <p class="text-stone-500 text-sm">{{ $item['teks'] }}</p>
            </div>
            @endforeach
        </div>

        <a href="{{ route('donasi') }}"
           class="inline-block bg-amber-600 hover:bg-amber-500 text-white font-semibold px-10 py-3 rounded-full transition">
            Donasi Sekarang
        </a>
    </div>
@endsection
