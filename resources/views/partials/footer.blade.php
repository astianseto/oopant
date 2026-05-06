{{-- ===========================
     PARTIAL: partials/footer.blade.php
     Berisi: Mitra + Copyright
=========================== --}}

<footer class="bg-stone-800 text-stone-300 pt-10 pb-6">
    <div class="max-w-6xl mx-auto px-6">

        {{-- Mitra --}}
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-8">

            <p class="text-sm font-semibold text-stone-400 tracking-wide uppercase">Mitra Kami</p>

            <div class="flex items-center gap-8 flex-wrap justify-center">
                <img src="{{ asset('images/mitra/walhi.png') }}"
                     alt="WALHI" class="h-8 object-contain opacity-80 hover:opacity-100 transition">
                <img src="{{ asset('images/mitra/ford-foundation.png') }}"
                     alt="Ford Foundation" class="h-8 object-contain opacity-80 hover:opacity-100 transition">
                <img src="{{ asset('images/mitra/rfn.png') }}"
                     alt="Rainforest Foundation Norway" class="h-8 object-contain opacity-80 hover:opacity-100 transition">
            </div>

            {{-- Sosial Media --}}
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-white transition" aria-label="Facebook">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                    </svg>
                </a>
                <a href="#" class="hover:text-white transition" aria-label="Twitter/X">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                    </svg>
                </a>
                <a href="#" class="hover:text-white transition" aria-label="Instagram">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5" fill="none" stroke="currentColor" stroke-width="2"/>
                        <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>
                    </svg>
                </a>
            </div>

        </div>

        {{-- Divider --}}
        <div class="border-t border-stone-700 pt-6">
            <p class="text-center text-xs text-stone-500">
                &copy; {{ date('Y') }} Yayasan Ompi-ompi Perempuan Adat Ngata Toro. Semua hak dilindungi.
            </p>
        </div>

    </div>
</footer>
