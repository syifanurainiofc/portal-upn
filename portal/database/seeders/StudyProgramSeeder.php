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
                'faculty' => 'Fakultas Ilmu Pendidikan',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'menu_book',
                'description' => 'Menyiapkan guru kelas dasar yang inovatif, adaptif, dan berkarakter melalui pembelajaran berbasis praktik dan riset sekolah.',
                'profile' => 'Program studi PGSD UPN mempersiapkan pendidik sekolah dasar yang menguasai pedagogi, literasi-numerasi, dan pengelolaan kelas inklusif.',
            ],
            [
                'name' => 'S1 Pendidikan Matematika',
                'slug' => 's1-pendidikan-matematika',
                'degree' => 'S1',
                'faculty' => 'Fakultas MIPA',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'calculate',
                'description' => 'Penguasaan pedagogi matematika komputasional dan riset pembelajaran untuk menjawab tantangan numerasi nasional.',
                'profile' => 'Program studi Pendidikan Matematika mengintegrasikan pemodelan, teknologi pembelajaran, dan asesmen numerasi untuk calon guru matematika profesional.',
            ],
            [
                'name' => 'S1 Teknologi Pendidikan',
                'slug' => 's1-teknologi-pendidikan',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Pendidikan',
                'accreditation' => 'Akreditasi Baik Sekali',
                'icon' => 'computer',
                'description' => 'Desain sistem pembelajaran digital dan pengembangan media ajar untuk ekosistem belajar modern.',
                'profile' => 'Program studi Teknologi Pendidikan fokus pada desain instruksional, media pembelajaran, dan evaluasi teknologi pendidikan.',
            ],
        ];

        foreach ($items as $item) {
            StudyProgram::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
