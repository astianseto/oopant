<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    // Halaman daftar berita
    public function index()
    {
        $berita = Berita::published()->paginate(9);

        return view('berita.index', compact('berita'));
    }

    // Halaman detail berita
    public function show(string $slug)
    {
        $berita = Berita::where('slug', $slug)
                        ->where('is_published', true)
                        ->firstOrFail();

        // Berita terkait (kategori sama, exclude current)
        $terkait = Berita::published()
                         ->where('kategori', $berita->kategori)
                         ->where('id', '!=', $berita->id)
                         ->limit(3)
                         ->get();

        return view('berita.detail', compact('berita', 'terkait'));
    }
}