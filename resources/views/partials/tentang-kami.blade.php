{{-- ===========================
     PARTIAL: partials/tentang-kami.blade.php
     Section 2: Tentang Kami
=========================== --}}

<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">

        {{-- Judul Section --}}
        <h2 class="text-2xl font-bold text-stone-800 mb-8 flex items-center gap-4">
            Tentang Kami
            <span class="flex-1 h-px bg-stone-300"></span>
        </h2>

        {{-- Konten --}}
        <div class="flex flex-col md:flex-row gap-8 items-center">

            {{-- Foto --}}
            <div class="md:w-2/5">
                <img src="{{ asset('images/tentang-kami.jpg') }}"
                     alt="Perempuan Adat Ngata Toro"
                     class="rounded-lg w-full object-cover shadow-md">
            </div>

            {{-- Teks --}}
            <div class="md:w-3/5">
                <p class="text-stone-600 text-base leading-relaxed mb-6">
                    OPANT adalah organisasi perempuan adat di Ngata Toro yang menjaga hutan,
                    pengetahuan tradisional, dan keberlanjutan kehidupan masyarakat adat.
                </p>
                <a href="{{ route('perempuan-adat') }}"
                   class="inline-flex items-center gap-2 bg-green-700 hover:bg-green-600
                          text-white text-sm font-semibold px-5 py-2 rounded transition">
                    Selengkapnya &rsaquo;
                </a>
            </div>

        </div>
    </div>
</section>
