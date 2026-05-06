@extends('layouts.app', ['title' => 'Kontak - OPANT'])

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-16">
        <h1 class="text-3xl font-bold text-stone-800 mb-2">Kontak</h1>
        <p class="text-stone-500 mb-10">Hubungi kami untuk informasi lebih lanjut atau kerja sama.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            {{-- Info Kontak --}}
            <div class="space-y-6">
                <div>
                    <p class="font-semibold text-stone-700 mb-1">📍 Alamat</p>
                    <p class="text-stone-500 text-sm">Desa Ngata Toro, Kecamatan Kulawi,<br>Kabupaten Sigi, Sulawesi Tengah</p>
                </div>
                <div>
                    <p class="font-semibold text-stone-700 mb-1">📧 Email</p>
                    <a href="mailto:info@opant.org" class="text-green-700 hover:underline text-sm">info@opant.org</a>
                </div>
                <div>
                    <p class="font-semibold text-stone-700 mb-1">📱 Telepon</p>
                    <p class="text-stone-500 text-sm">+62 xxx xxxx xxxx</p>
                </div>
            </div>

            {{-- Form Kontak --}}
            <div class="bg-white rounded-xl shadow-sm p-6 border border-stone-100">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1">Nama</label>
                        <input type="text" placeholder="Nama lengkap Anda"
                               class="w-full border border-stone-300 rounded-lg px-4 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1">Email</label>
                        <input type="email" placeholder="email@anda.com"
                               class="w-full border border-stone-300 rounded-lg px-4 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1">Pesan</label>
                        <textarea rows="4" placeholder="Tulis pesan Anda..."
                                  class="w-full border border-stone-300 rounded-lg px-4 py-2 text-sm
                                         focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                    </div>
                    <button class="w-full bg-green-700 hover:bg-green-600 text-white font-semibold
                                   py-2 rounded-lg transition text-sm">
                        Kirim Pesan
                    </button>
                </div>
            </div>

        </div>
    </div>
@endsection
