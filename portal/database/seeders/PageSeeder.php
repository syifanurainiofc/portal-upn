<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'key' => 'sambutan-pimpinan',
                'title' => 'Sambutan Pimpinan',
                'slug' => 'sambutan-pimpinan',
                'content' => "Selamat datang di portal resmi Universitas Pendidikan Nusantara. Sebagai institusi pendidikan tinggi yang berfokus pada pengembangan ilmu kependidikan dan teknologi pembelajaran, kami berkomitmen menghadirkan ekosistem akademik yang inklusif, inovatif, dan berdampak nyata bagi sekolah serta masyarakat luas.\n\nMelalui integrasi riset terapan dan Repositori Perangkat Ajar terbuka, dosen dan mahasiswa kami terus berkolaborasi menciptakan modul pembelajaran berkualitas yang dapat diakses oleh guru di seluruh pelosok Nusantara.",
                'image_path' => 'images/rektor_portrait.jpg',
            ],
            [
                'key' => 'visi-misi',
                'title' => 'Visi dan Misi',
                'slug' => 'visi-misi',
                'content' => "Visi:\nMenjadi universitas kependidikan unggul yang menghasilkan pendidik profesional, adaptif, dan berdaya saing global.\n\nMisi:\n1. Menyelenggarakan pendidikan berkualitas berbasis riset dan teknologi pembelajaran.\n2. Mengembangkan inovasi perangkat ajar yang bermanfaat bagi sekolah dan masyarakat.\n3. Membangun kemitraan strategis dengan lembaga pendidikan nasional dan internasional.\n4. Menumbuhkan budaya akademik yang inklusif, berintegritas, dan berorientasi pada dampak.",
                'image_path' => null,
            ],
            [
                'key' => 'sejarah',
                'title' => 'Sejarah Singkat',
                'slug' => 'sejarah-singkat',
                'content' => "Universitas Pendidikan Nusantara didirikan sebagai lembaga pendidikan tinggi yang berkomitmen mencetak pendidik profesional bagi bangsa. Seiring perkembangan kebutuhan pendidikan nasional, UPN terus memperkuat mutu akademik, riset kependidikan, dan layanan pengabdian masyarakat.\n\nSaat ini UPN mengelola berbagai program studi kependidikan dengan jejaring sekolah mitra serta repositori perangkat ajar terbuka untuk mendukung praktik pembelajaran di seluruh Indonesia.",
                'image_path' => 'images/hero_kampus.jpg',
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(['key' => $page['key']], $page);
        }
    }
}
