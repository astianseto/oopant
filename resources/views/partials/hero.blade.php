{{-- ===========================
     PARTIAL: partials/hero.blade.php
     Section 1: Hero / Banner Utama
=========================== --}}

<section class="relative h-[520px] bg-cover bg-center flex items-center"
         style="background-image: url('{{ asset('https://media.istockphoto.com/id/1679387122/id/foto/potret-ibu-dan-anak-perempuan-india-di-hutan.jpg?s=1024x1024&w=is&k=20&c=UHi8xEhdbPENrdzy5xywxbIJt4K6wfMd_EyUFzYktk4=') }}')">

    {{-- Overlay gelap --}}
    <div class="absolute inset-0 bg-black/50"></div>

    {{-- Konten Hero --}}
    <div class="relative z-10 max-w-6xl text-left mx-12 ">
        <h1 class="text-4xl md:text-5xl font-bold text-white leading-tight mb-3 ml-12">
            Ompi-ompi Perempuan <br> Adat Ngata Toro
        </h1>
        <p class="text-stone-200 text-lg mb-8 ml-12">
            Perempuan penjaga hutan dan pengetahuan leluhur.
        </p>
        <div class="flex gap-4 ml-12">
            <a href="{{ route('program') }}"
               class="bg-green-700 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded transition">
                Pelajari Program
            </a>
            <a href="{{ route('dukung-kami') }}"
               class="bg-amber-600 hover:bg-amber-500 text-white font-semibold px-6 py-3 rounded transition">
                Dukung Gerakan Kami
            </a>
        </div>
    </div>

</section>
