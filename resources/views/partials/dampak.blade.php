{{-- ===========================
     PARTIAL: partials/dampak.blade.php
     Section 4: Dampak Kami (Statistik)
=========================== --}}

<section class="py-14 bg-stone-200">
    <div class="max-w-6xl mx-auto px-6">

        {{-- Judul Section --}}
        <h2 class="text-2xl font-bold text-stone-800 mb-10 flex items-center gap-4">
            Dampak Kami
            <span class="flex-1 h-px bg-stone-400"></span>
        </h2>

        {{-- Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-stone-400
                    bg-stone-100 rounded-xl overflow-hidden shadow-sm">

            <div class="flex items-center gap-4 px-8 py-8">
                <span class="text-4xl font-extrabold text-stone-800">60+</span>
                <span class="text-stone-600 text-sm leading-tight">Perempuan<br>Adat Terlibat</span>
            </div>

            <div class="flex items-center gap-4 px-8 py-8">
                <img src="{{ asset('images/icons/hutan.png') }}" alt="Hutan" class="h-10 w-10">
                <span class="text-4xl font-extrabold text-stone-800">3</span>
                <span class="text-stone-600 text-sm leading-tight">Kawasan<br>Hutan Dijaga</span>
            </div>

            <div class="flex items-center gap-4 px-8 py-8">
                <img src="{{ asset('images/icons/pengetahuan.png') }}" alt="Pengetahuan" class="h-10 w-10">
                <span class="text-4xl font-extrabold text-stone-800">15</span>
                <span class="text-stone-600 text-sm leading-tight">Pengetahuan Lokal<br>Terdokumentasi</span>
            </div>

        </div>
    </div>
</section>
