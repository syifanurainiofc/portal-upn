<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['label' => 'SIAKAD (Sistem Informasi Akademik)', 'url' => 'https://siakad.upn.ac.id', 'category' => 'sistem_informasi', 'order' => 1],
            ['label' => 'E-Learning & Kuliah Daring (SPADA)', 'url' => 'https://spada.upn.ac.id', 'category' => 'sistem_informasi', 'order' => 2],
            ['label' => 'Perpustakaan Digital (Digilib)', 'url' => 'https://perpustakaan.upn.ac.id', 'category' => 'repositori', 'order' => 3],
            ['label' => 'LPPM & Portal Jurnal Ilmiah', 'url' => 'https://lppm.upn.ac.id', 'category' => 'repositori', 'order' => 4],
        ];

        foreach ($items as $item) {
            SiteLink::query()->updateOrCreate(
                ['label' => $item['label'], 'category' => $item['category']],
                $item
            );
        }
    }
}
