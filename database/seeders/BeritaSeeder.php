<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul'        => 'Perempuan Adat Ngata Toro Berhasil Jaga 3 Kawasan Hutan',
                'kategori'     => 'Lingkungan',
                'ringkasan'    => 'Selama tiga tahun terakhir, para perempuan adat Ngata Toro aktif memantau dan menjaga kawasan hutan adat dari ancaman deforestasi.',
                'isi'          => '<p>Yayasan Ompi-ompi Perempuan Adat Ngata Toro (OPANT) terus menunjukkan peran pentingnya dalam menjaga kelestarian hutan dan pengetahuan tradisional di wilayah Ngata Toro, Sulawesi Tengah.</p><p>Melalui berbagai program pemberdayaan, para perempuan adat aktif terlibat dalam pemantauan kawasan hutan, pelestarian benih lokal, dan dokumentasi pengetahuan leluhur yang telah diwariskan turun-temurun.</p>',
                'penulis'      => 'Tim OPANT',
                'published_at' => '2025-03-10',
            ],
            [
                'judul'        => 'Pelatihan Pertanian Organik untuk 60 Perempuan Adat',
                'kategori'     => 'Program',
                'ringkasan'    => 'OPANT menyelenggarakan pelatihan pertanian organik berbasis kearifan lokal yang diikuti 60 perempuan adat dari Ngata Toro.',
                'isi'          => '<p>Pelatihan ini merupakan bagian dari program pemberdayaan ekonomi perempuan adat yang bertujuan meningkatkan ketahanan pangan dan penghasilan keluarga.</p><p>Peserta dibekali pengetahuan tentang teknik pertanian organik yang ramah lingkungan dan selaras dengan kearifan lokal masyarakat adat Ngata Toro.</p>',
                'penulis'      => 'Tim OPANT',
                'published_at' => '2025-02-25',
            ],
            [
                'judul'        => 'OPANT Perkuat Kerja Sama dengan Rainforest Foundation Norway',
                'kategori'     => 'Kemitraan',
                'ringkasan'    => 'Penandatanganan perjanjian kerja sama antara OPANT dan Rainforest Foundation Norway untuk mendukung program pelestarian hutan adat.',
                'isi'          => '<p>Kerja sama ini mencakup dukungan teknis dan finansial untuk program pemantauan hutan adat, pelatihan masyarakat, dan dokumentasi pengetahuan lokal selama tiga tahun ke depan.</p>',
                'penulis'      => 'Tim OPANT',
                'published_at' => '2025-02-12',
            ],
            [
                'judul'        => '15 Pengetahuan Lokal Ngata Toro Resmi Terdokumentasi',
                'kategori'     => 'Dokumentasi',
                'ringkasan'    => 'OPANT berhasil mendokumentasikan 15 pengetahuan lokal masyarakat adat Ngata Toro dalam bentuk buku dan video dokumenter.',
                'isi'          => '<p>Dokumentasi ini mencakup pengetahuan tentang tanaman obat, teknik pertanian tradisional, ritual adat, dan sistem pengelolaan sumber daya alam yang telah diwariskan selama berabad-abad.</p>',
                'penulis'      => 'Tim OPANT',
                'published_at' => '2025-01-30',
            ],
            [
                'judul'        => 'Produk Anyaman Perempuan Adat Tembus Pasar Nasional',
                'kategori'     => 'Ekonomi',
                'ringkasan'    => 'Produk kerajinan anyaman tradisional hasil karya perempuan adat Ngata Toro kini mulai dipasarkan secara nasional melalui platform digital.',
                'isi'          => '<p>Melalui program ekonomi kreatif, OPANT membantu para pengrajin perempuan adat memasarkan produk anyaman mereka ke pasar yang lebih luas, meningkatkan pendapatan keluarga secara signifikan.</p>',
                'penulis'      => 'Tim OPANT',
                'published_at' => '2025-01-15',
            ],
            [
                'judul'        => 'Festival Hutan Adat Ngata Toro 2025 Resmi Dibuka',
                'kategori'     => 'Lingkungan',
                'ringkasan'    => 'Festival tahunan sebagai bentuk syukur atas kelestarian hutan adat dan penghargaan kepada para penjaganya.',
                'isi'          => '<p>Festival Hutan Adat 2025 dihadiri ratusan warga dan tamu undangan dari berbagai daerah, menampilkan pertunjukan seni budaya, pameran hasil alam, dan diskusi tentang pelestarian lingkungan.</p>',
                'penulis'      => 'Tim OPANT',
                'published_at' => '2025-01-05',
            ],
        ];

        foreach ($data as $item) {
            Berita::create($item);
        }
    }
}