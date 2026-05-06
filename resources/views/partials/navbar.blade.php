{{-- ===========================
     PARTIAL: partials/navbar.blade.php
     Berisi: Menu navigasi utama (Responsive)
=========================== --}}

<nav class="bg-stone-700">
    <div class="max-w-6xl mx-auto px-6">
        <!-- Hamburger button for mobile -->
        <div class="flex md:hidden items-center justify-between py-3">
            <button id="mobile-menu-toggle" class="text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Navigation menu -->
        <ul id="mobile-menu" class="hidden md:flex items-center justify-center gap-1 text-sm font-medium flex-col md:flex-row">

            <li>
                <a href="{{ route('home') }}"
                   class="block px-4 py-3 hover:bg-stone-600 transition w-full md:w-auto
                          {{ request()->routeIs('home') ? 'text-amber-400 border-b-2 border-amber-400 md:border-b-2' : 'text-stone-200' }}">
                    Beranda
                </a>
            </li>

            <li>
                <a href="{{ route('perempuan-adat') }}"
                   class="block px-4 py-3 hover:bg-stone-600 transition w-full md:w-auto
                          {{ request()->routeIs('perempuan-adat') ? 'text-amber-400 border-b-2 border-amber-400 md:border-b-2' : 'text-stone-200' }}">
                    Perempuan Adat
                </a>
            </li>

            <li>
                <a href="{{ route('pengetahuan-lokal') }}"
                   class="block px-4 py-3 hover:bg-stone-600 transition w-full md:w-auto
                          {{ request()->routeIs('pengetahuan-lokal') ? 'text-amber-400 border-b-2 border-amber-400 md:border-b-2' : 'text-stone-200' }}">
                    Pengetahuan Lokal
                </a>
            </li>

            <li>
                <a href="{{ route('program') }}"
                   class="block px-4 py-3 hover:bg-stone-600 transition w-full md:w-auto
                          {{ request()->routeIs('program') ? 'text-amber-400 border-b-2 border-amber-400 md:border-b-2' : 'text-stone-200' }}">
                    Program
                </a>
            </li>

            <li>
                <a href="{{ route('cerita') }}"
                   class="block px-4 py-3 hover:bg-stone-600 transition w-full md:w-auto
                          {{ request()->routeIs('cerita') ? 'text-amber-400 border-b-2 border-amber-400 md:border-b-2' : 'text-stone-200' }}">
                    Cerita
                </a>
            </li>
            <li>
                <a href="{{ route('berita') }}"
                class="block px-4 py-3 hover:bg-stone-600 transition
                        {{ request()->routeIs('berita*') ? 'text-amber-400 border-b-2 border-amber-400' : 'text-stone-200' }}">
                    <i class="fas fa-newspaper mr-1"></i> Berita
                </a>
            </li>
            <li>
                <a href="{{ route('dukung-kami') }}"
                   class="block px-4 py-3 hover:bg-stone-600 transition w-full md:w-auto
                          {{ request()->routeIs('dukung-kami') ? 'text-amber-400 border-b-2 border-amber-400 md:border-b-2' : 'text-stone-200' }}">
                    Dukung Kami
                </a>
            </li>

            <li>
                <a href="{{ route('kontak') }}"
                   class="block px-4 py-3 hover:bg-stone-600 transition w-full md:w-auto
                          {{ request()->routeIs('kontak') ? 'text-amber-400 border-b-2 border-amber-400 md:border-b-2' : 'text-stone-200' }}">
                    Kontak
                </a>
            </li>

        </ul>
    </div>
</nav>

<script>
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    menuToggle?.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // Close menu when clicking on a link
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });
    });
</script>
