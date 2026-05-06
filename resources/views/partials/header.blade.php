{{-- ===========================
     PARTIAL: partials/header.blade.php
     Berisi: Top bar + Navigasi
=========================== --}}

<header class="bg-stone-800 text-white sticky top-0 z-50 shadow-md">

    {{-- TOP BAR: Logo + Tombol Donasi --}}
    <div class="flex items-center justify-between px-6 py-3 border-b border-stone-700">

        {{-- Logo & Nama Yayasan --}}
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo OPANT" class="h-10 w-10 object-contain">
            <span class="font-semibold text-sm leading-tight max-w-xs">
                Yayasan Ompi-ompi Perempuan Adat Ngata Toro
            </span>
        </div>

        {{-- Tombol Donasi --}}
        <a href="{{ route('donasi') }}"
           class="bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold px-4 py-2 rounded transition">
            Donasi Sekarang
        </a>
    </div>

    {{-- NAVIGASI UTAMA --}}
    @include('partials.navbar')

</header>
