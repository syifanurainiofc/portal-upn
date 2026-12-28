<?php

namespace App\Http\Controllers\Public;

use App\Data\PortalData;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\HeaderUtils;

class PerangkatAjarController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $level = trim((string) $request->query('jenjang', ''));
        $program = trim((string) $request->query('program_studi', ''));
        $subject = trim((string) $request->query('mata_pelajaran', ''));

        $all = collect(PortalData::teachingMaterials());
        $items = $all
            ->when($query !== '', fn (Collection $collection) => $collection->filter(function (array $item) use ($query) {
                $haystack = mb_strtolower($item['title'].' '.$item['program_studi'].' '.$item['subject']);
                return str_contains($haystack, mb_strtolower($query));
            }))
            ->when($level !== '', fn (Collection $collection) => $collection->where('level', $level))
            ->when($program !== '', fn (Collection $collection) => $collection->where('program_studi', $program))
            ->when($subject !== '', fn (Collection $collection) => $collection->where('subject', $subject))
            ->values();

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 6;
        $materials = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.perangkat-ajar.index', [
            'materials' => $materials,
            'total' => $items->count(),
            'levels' => $all->pluck('level')->unique()->values()->all(),
            'programs' => $all->pluck('program_studi')->unique()->values()->all(),
            'subjects' => $all->pluck('subject')->unique()->values()->all(),
            'filters' => [
                'q' => $query,
                'jenjang' => $level,
                'program_studi' => $program,
                'mata_pelajaran' => $subject,
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $material = collect(PortalData::teachingMaterials())->firstWhere('slug', $slug);
        abort_if($material === null, 404);

        $related = collect(PortalData::teachingMaterials())
            ->reject(fn (array $item) => $item['slug'] === $slug)
            ->take(3)
            ->values()
            ->all();

        return view('public.perangkat-ajar.show', [
            'material' => $material,
            'related' => $related,
        ]);
    }

    public function download(string $slug): Response
    {
        $material = collect(PortalData::teachingMaterials())->firstWhere('slug', $slug);
        abort_if($material === null, 404);

        $filename = $material['slug'].'.txt';
        $content = "Contoh berkas unduhan (dummy) - Portal UPN\n\n"
            ."Judul: {$material['title']}\n"
            ."Program Studi: {$material['program_studi']}\n"
            ."Jenjang: {$material['level']}\n"
            ."Mata Pelajaran: {$material['subject']}\n\n"
            ."Berkas asli (PDF/DOCX/PPTX) akan tersedia setelah modul admin dan penyimpanan berkas diimplementasikan.";

        $disposition = HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, $filename);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => $disposition,
        ]);
    }
}
