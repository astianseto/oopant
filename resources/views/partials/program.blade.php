{{-- ===========================
     PARTIAL: partials/program.blade.php
     Section 3: Program Kami
=========================== --}}

<section class="py-16 bg-stone-100">
    <div class="max-w-6xl mx-auto px-6">

        {{-- Judul Section --}}
        <h2 class="text-2xl font-bold text-stone-800 mb-10 flex items-center gap-4">
            Program Kami
            <span class="flex-1 h-px bg-stone-300"></span>
        </h2>

        {{-- Grid Program --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @php
            $programs = [
                ['icon' => 'images/icons/penjaga-hutan.png',        'label' => 'Penjaga Hutan'],
                ['icon' => 'images/icons/pertanian-tradisional.png', 'label' => 'Pertanian Tradisional'],
                ['icon' => 'images/icons/pendidikan-lingkungan.png', 'label' => 'Pendidikan Lingkungan'],
                ['icon' => 'images/icons/ekonomi-perempuan.png',     'label' => 'Ekonomi Perempuan'],
            ];
            @endphp

            @foreach ($programs as $program)
            <div class="bg-white rounded-xl p-6 flex flex-col items-center text-center shadow-sm
                        hover:shadow-md transition group">
                <img src="{{ asset($program['icon']) }}"
                     alt="{{ $program['label'] }}"
                     class="h-20 w-20 object-contain mb-4 group-hover:scale-105 transition-transform">
                <p class="text-stone-700 font-semibold text-sm">{{ $program['label'] }}</p>
            </div>
            @endforeach

        </div>
    </div>
</section>
