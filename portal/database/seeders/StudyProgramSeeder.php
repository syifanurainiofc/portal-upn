<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'S1 Pendidikan Guru Sekolah Dasar',
                'slug' => 's1-pendidikan-guru-sekolah-dasar',
                'degree' => 'S1',
                'description' => 'Menyiapkan guru kelas dasar yang inovatif, adaptif, dan berkarakter melalui pembelajaran berbasis praktik dan riset sekolah.',
                'image_path' => null,
            ],
            [
                'name' => 'S1 Pendidikan Matematika',
                'slug' => 's1-pendidikan-matematika',
                'degree' => 'S1',
                'description' => 'Penguasaan pedagogi matematika komputasional dan riset pembelajaran untuk menjawab tantangan numerasi nasional.',
                'image_path' => null,
            ],
            [
                'name' => 'S1 Teknologi Pendidikan',
                'slug' => 's1-teknologi-pendidikan',
                'degree' => 'S1',
                'description' => 'Desain sistem pembelajaran digital dan pengembangan media ajar untuk ekosistem belajar modern.',
                'image_path' => null,
            ],
        ];

        foreach ($items as $item) {
            StudyProgram::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
