{{-- ===========================
     PARTIAL: partials/berita.blade.php
     Section: Berita Terbaru (data dari database)
=========================== --}}

<section class="py-16 bg-stone-50">
    <div class="max-w-6xl mx-auto px-6">

        <div class="flex items-center justify-between mb-10">
            <h2 class="text-2xl font-bold text-stone-800 flex items-center gap-3">
                <i class="fas fa-newspaper text-green-700"></i> Berita Terbaru
            </h2>
            <a href="{{ route('berita') }}"
               class="text-sm font-semibold text-green-700 hover:text-green-600 flex items-center gap-1">
                Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        @if($beritaTerbaru->isEmpty())
            <p class="text-stone-400 text-sm">Belum ada berita.</p>
        @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($beritaTerbaru as $item)
            <a href="{{ route('berita.detail', $item->slug) }}"
               class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition block">
                <div class="h-48 overflow-hidden bg-stone-200">
                    <img src="{{ $item->gambar_url }}"
                         alt="{{ $item->judul }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-5">
                    <span class="inline-block text-xs font-semibold bg-green-100 text-green-700
                                 px-3 py-1 rounded-full mb-3">
                        {{ $item->kategori }}
                    </span>
                    <h3 class="font-bold text-stone-800 text-sm leading-snug mb-3
                               group-hover:text-green-700 transition line-clamp-2">
                        {{ $item->judul }}
                    </h3>
                    <p class="text-xs text-stone-400 flex items-center gap-1">
                        <i class="fas fa-calendar-alt"></i> {{ $item->tanggal }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
        @endif

    </div>
</section>
