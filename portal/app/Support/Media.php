<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Media
{
    /**
     * Resolve a stored path into a public URL using the configured default disk.
     * Legacy asset paths shipped in public/images remain supported.
     */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        $disk = Storage::disk();

        if (config('filesystems.default') !== 's3' && ! $disk->exists($path) && file_exists(public_path($path))) {
            return asset($path);
        }

        return $disk->url($path);
    }

    public static function upload(UploadedFile $file, string $directory): string
    {
        $filename = uniqid('', true).'.'.$file->getClientOriginalExtension();

        return Storage::disk()->putFileAs($directory, $file, $filename);
    }

    public static function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk()->exists($path)) {
            Storage::disk()->delete($path);
        }
    }

    public static function exists(?string $path): bool
    {
        return (bool) $path && Storage::disk()->exists($path);
    }

    public static function formattedSize(?string $path): ?string
    {
        if (! $path || ! Storage::disk()->exists($path)) {
            return null;
        }

        $bytes = Storage::disk()->size($path);

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.').' MB';
        }

        return max(1, (int) round($bytes / 1024)).' KB';
    }

    public static function download(?string $path, string $filename): StreamedResponse
    {
        abort_unless($path && Storage::disk()->exists($path), 404);

        return Storage::disk()->download($path, $filename);
    }

    /**
     * Write a minimal valid PDF used by the seeder for sample teaching materials.
     */
    public static function putSamplePdf(string $path, string $title): void
    {
        $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $title);
        $stream = "BT /F1 14 Tf 50 750 Td (Portal UPN - Perangkat Ajar) Tj 0 -30 Td ({$escaped}) Tj ET";

        $objects = [
            '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj',
            '2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj',
            '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >> endobj',
            '4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj',
            '5 0 obj << /Length '.strlen($stream)." >> stream\n{$stream}\nendstream endobj",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[$index + 1] = strlen($pdf);
            $pdf .= $object."\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= str_pad((string) $offset, 10, '0', STR_PAD_LEFT)." 00000 n \n";
        }

        $pdf .= "trailer << /Size 6 /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        Storage::disk()->put($path, $pdf);
    }
}
