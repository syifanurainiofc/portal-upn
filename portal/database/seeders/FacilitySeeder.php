<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Perpustakaan Digital & Ruang Baca Terpadu',
                'slug' => 'perpustakaan-digital-ruang-baca-terpadu',
                'description' => 'Koleksi lebih dari 85.000 judul buku cetak, akses jurnal ilmiah internasional, dan ruang diskusi kolaboratif.',
                'image_path' => 'images/fasilitas_perpustakaan.jpg',
            ],
            [
                'name' => 'Laboratorium Microteaching & Studio Ajar',
                'slug' => 'laboratorium-microteaching-studio-ajar',
                'description' => 'Simulasi kelas pintar dengan perangkat rekam pembelajaran dan papan interaktif digital untuk latihan mengajar.',
                'image_path' => 'images/fasilitas_lab.jpg',
            ],
        ];

        foreach ($items as $item) {
            Facility::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
