<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeachingMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('email', 'admin@upn.ac.id')->first() ?? User::factory()->admin()->create();
        $pgsd = StudyProgram::query()->where('slug', 's1-pendidikan-guru-sekolah-dasar')->first();
        $math = StudyProgram::query()->where('slug', 's1-pendidikan-matematika')->first();
        $tekpen = StudyProgram::query()->where('slug', 's1-teknologi-pendidikan')->first();

        $items = [
            [
                'study_program_id' => $math?->id,
                'title' => 'Modul Ajar Kalkulus Diferensial Berbasis Kontekstual',
                'slug' => 'modul-ajar-kalkulus-diferensial-berbasis-kontekstual',
                'level' => 'SMA / Fase F',
                'subject' => 'Matematika',
                'description' => 'Perangkat ajar lengkap meliputi alur tujuan pembelajaran, LKPD, dan asesmen formatif.',
                'file_path' => null,
                'file_type' => 'PDF',
                'download_count' => 1240,
                'is_published' => true,
            ],
            [
                'study_program_id' => $pgsd?->id,
                'title' => 'Perangkat Ajar Literasi Membaca Cerita Rakyat Nusantara',
                'slug' => 'perangkat-ajar-literasi-membaca-cerita-rakyat-nusantara',
                'level' => 'SD / Fase B',
                'subject' => 'Bahasa Indonesia',
                'description' => 'Dilengkapi media kartu bergambar dan panduan diskusi kelompok untuk siswa kelas IV SD.',
                'file_path' => null,
                'file_type' => 'DOCX',
                'download_count' => 985,
                'is_published' => true,
            ],
            [
                'study_program_id' => $tekpen?->id,
                'title' => 'RPS & Modul Desain Pembelajaran Daring Interaktif',
                'slug' => 'rps-modul-desain-pembelajaran-daring-interaktif',
                'level' => 'Perguruan Tinggi',
                'subject' => 'Teknologi Pembelajaran',
                'description' => 'Rencana Pembelajaran Semester berbasis Outcome-Based Education (OBE) untuk 16 pertemuan.',
                'file_path' => null,
                'file_type' => 'PDF',
                'download_count' => 518,
                'is_published' => true,
            ],
        ];

        foreach ($items as $item) {
            if (! $item['study_program_id']) {
                continue;
            }

            TeachingMaterial::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['user_id' => $author->id]
            );
        }
    }
}
