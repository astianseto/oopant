{{-- ===========================
     PARTIAL: partials/cerita.blade.php
     Section 5: Cerita dari Ngata Toro
=========================== --}}

<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">

        {{-- Judul Section --}}
        <h2 class="text-2xl font-bold text-stone-800 mb-10 flex items-center gap-4">
            Cerita dari Ngata Toro
            <span class="flex-1 h-px bg-stone-300"></span>
        </h2>

        {{-- Grid Cerita --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

            @php
            $cerita = [
                [
                    'gambar' => 'images/cerita/benih-padi.jpg',
                    'judul'  => 'Merawat Benih Padi Lokal',
                    'slug'   => 'merawat-benih-padi-lokal',
                ],
                [
                    'gambar' => 'images/cerita/hutan-adat.jpg',
                    'judul'  => 'Menjaga Hutan Adat',
                    'slug'   => 'menjaga-hutan-adat',
                ],
                [
                    'gambar' => 'images/cerita/air-kehidupan.jpg',
                    'judul'  => 'Air, Sumber Kehidupan',
                    'slug'   => 'air-sumber-kehidupan',
                ],
            ];
            @endphp

            @foreach ($cerita as $item)
            <a href="{{ route('cerita.detail', $item['slug']) }}"
               class="group block rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="h-52 overflow-hidden">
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

        {{-- Tombol Lihat Semua --}}
        <div class="text-center">
            <a href="{{ route('cerita') }}"
               class="inline-block bg-amber-600 hover:bg-amber-500 text-white font-semibold
                      px-8 py-3 rounded-full transition">
                Baca Cerita Lainnya &rsaquo;
            </a>
        </div>

    </div>
</section>
