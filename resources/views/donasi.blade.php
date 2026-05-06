@extends('layouts.app', ['title' => 'Donasi - OPANT'])

@section('content')
    <div class="max-w-2xl mx-auto px-6 py-16">
        <h1 class="text-3xl font-bold text-stone-800 mb-2">Donasi</h1>
        <p class="text-stone-500 mb-10">Setiap kontribusi Anda sangat berarti bagi perempuan adat Ngata Toro.</p>

        <div class="bg-white rounded-xl shadow-sm p-8 border border-stone-100">

            {{-- Pilihan nominal --}}
            <p class="font-semibold text-stone-700 mb-4">Pilih Nominal Donasi</p>
            <div class="grid grid-cols-3 gap-3 mb-6">
                @foreach (['50.000', '100.000', '250.000', '500.000', '1.000.000', 'Lainnya'] as $nominal)
                <button class="border border-stone-300 hover:border-amber-500 hover:text-amber-600
                               text-stone-700 text-sm font-semibold py-2 px-3 rounded-lg transition">
                    Rp {{ $nominal }}
                </button>
                @endforeach
            </div>

            <p class="text-stone-400 text-sm text-center">
                Integrasi pembayaran akan segera tersedia.
            </p>
        </div>
    </div>
@endsection
