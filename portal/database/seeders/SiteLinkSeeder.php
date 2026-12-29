<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['label' => 'SIAKAD', 'url' => 'https://siakad.upn.ac.id', 'category' => 'sistem_informasi', 'order' => 1],
            ['label' => 'SPADA', 'url' => 'https://spada.upn.ac.id', 'category' => 'sistem_informasi', 'order' => 2],
            ['label' => 'PMB', 'url' => 'https://pmb.upn.ac.id', 'category' => 'sistem_informasi', 'order' => 3],
            ['label' => 'Perpustakaan Digital', 'url' => 'https://perpustakaan.upn.ac.id', 'category' => 'sistem_informasi', 'order' => 4],
        ];

        foreach ($items as $item) {
            SiteLink::query()->updateOrCreate(
                ['label' => $item['label'], 'category' => $item['category']],
                $item
            );
        }
    }
}
