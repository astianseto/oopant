@extends('layouts.app', ['title' => 'Program - OPANT'])

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-16">
        <h1 class="text-3xl font-bold text-stone-800 mb-2">Program Kami</h1>
        <p class="text-stone-500 mb-10">Kegiatan dan program yang kami jalankan bersama perempuan adat.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
            $programs = [
                ['judul' => 'Penjaga Hutan',           'deskripsi' => 'Program perlindungan dan pemantauan kawasan hutan adat Ngata Toro.'],
                ['judul' => 'Pertanian Tradisional',   'deskripsi' => 'Pelestarian praktik pertanian lokal termasuk perawatan benih padi lokal.'],
                ['judul' => 'Pendidikan Lingkungan',   'deskripsi' => 'Edukasi lingkungan untuk generasi muda masyarakat adat.'],
                ['judul' => 'Ekonomi Perempuan',       'deskripsi' => 'Pemberdayaan ekonomi perempuan adat melalui produk lokal berkelanjutan.'],
            ];
            @endphp

            @foreach ($programs as $item)
            <div class="bg-white rounded-xl shadow-sm p-6 border border-stone-100">
                <h2 class="text-lg font-bold text-stone-800 mb-2">{{ $item['judul'] }}</h2>
                <p class="text-stone-500 text-sm leading-relaxed">{{ $item['deskripsi'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
@endsection
