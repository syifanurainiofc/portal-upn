<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Mencetak Pendidik Profesional dan Pemimpin Masa Depan Bangsa',
                'subtitle' => 'Universitas Pendidikan Nusantara menghadirkan kurikulum berbasis riset, teknologi pembelajaran digital, dan repositori perangkat ajar terbuka bagi seluruh pendidik Indonesia.',
                'image_path' => 'images/hero_kampus.jpg',
                'button_text' => 'Akses Perangkat Ajar',
                'button_url' => '/perangkat-ajar',
                'order' => 1,
            ],
            [
                'title' => '1.250+ Perangkat Ajar Terkurasi Siap Unduh untuk Guru Nusantara',
                'subtitle' => 'Akses modul ajar, RPP, dan bahan tayang Kurikulum Merdeka untuk jenjang PAUD, SD, SMP, SMA/SMK hingga Perguruan Tinggi secara gratis.',
                'image_path' => 'images/berita_riset.jpg',
                'button_text' => 'Buka Repositori',
                'button_url' => '/perangkat-ajar',
                'order' => 2,
            ],
            [
                'title' => 'Mengukuhkan 1.420 Lulusan Siap Mengabdi di Dunia Pendidikan',
                'subtitle' => 'Lulusan UPN dibekali kompetensi pedagogi modern, penguasaan teknologi kelas digital, serta jejaring sekolah mitra nasional.',
                'image_path' => 'images/berita_wisuda.jpg',
                'button_text' => 'Lihat Berita',
                'button_url' => '/berita',
                'order' => 3,
            ],
        ];

        foreach ($items as $item) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
