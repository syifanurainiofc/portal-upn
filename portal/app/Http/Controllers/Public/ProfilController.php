<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        $visiMisi = Page::query()->where('key', 'visi-misi')->first();
        $sejarah = Page::query()->where('key', 'sejarah')->first();

        $blocks = preg_split('/\n\s*\n/', trim((string) $visiMisi?->content)) ?: [];
        $visi = '';
        $misi = [];

        foreach ($blocks as $block) {
            $block = trim($block);

            if (str_starts_with($block, 'Visi:')) {
                $visi = trim(substr($block, strlen('Visi:')));
            } elseif (str_starts_with($block, 'Misi:')) {
                foreach (preg_split('/\n/', trim(substr($block, strlen('Misi:')))) ?: [] as $line) {
                    $line = trim(preg_replace('/^\d+[.)]\s*/', '', trim($line)) ?? '');

                    if ($line !== '') {
                        $misi[] = $line;
                    }
                }
            }
        }

        $sejarahParagraf = array_values(array_filter(
            preg_split('/\n\s*\n/', trim((string) $sejarah?->content)) ?: [],
            fn (string $paragraph) => trim($paragraph) !== ''
        ));

        return view('public.profil', [
            'profil' => [
                'visi' => $visi,
                'misi' => $misi,
                'sejarah' => $sejarahParagraf,
            ],
        ]);
    }
}
