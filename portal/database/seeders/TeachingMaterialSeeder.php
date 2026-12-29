<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use App\Support\Media;
use Illuminate\Database\Seeder;

class TeachingMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('email', env('ADMIN_EMAIL', 'admin@upn.ac.id'))->first() ?? User::factory()->admin()->create();
        $pgsd = StudyProgram::query()->where('slug', 's1-pendidikan-guru-sekolah-dasar')->first();
        $math = StudyProgram::query()->where('slug', 's1-pendidikan-matematika')->first();
        $tekpen = StudyProgram::query()->where('slug', 's1-teknologi-pendidikan')->first();

        $items = [
            ['pgsd' => $math, 'title' => 'Modul Ajar Kalkulus Diferensial Berbasis Kontekstual', 'slug' => 'modul-ajar-kalkulus-diferensial-berbasis-kontekstual', 'level' => 'SMA / Fase F', 'subject' => 'Matematika', 'description' => 'Perangkat ajar lengkap meliputi alur tujuan pembelajaran, LKPD, dan asesmen formatif.', 'download_count' => 1240],
            ['pgsd' => $pgsd, 'title' => 'Perangkat Ajar Literasi Membaca Cerita Rakyat Nusantara', 'slug' => 'perangkat-ajar-literasi-membaca-cerita-rakyat-nusantara', 'level' => 'SD / Fase B', 'subject' => 'Bahasa Indonesia', 'description' => 'Dilengkapi media kartu bergambar dan panduan diskusi kelompok untuk siswa kelas IV SD.', 'download_count' => 985],
            ['pgsd' => $pgsd, 'title' => 'RPP Terpadu Ekosistem Pesisir dan Konservasi Laut', 'slug' => 'rpp-terpadu-ekosistem-pesisir-dan-konservasi-laut', 'level' => 'SMP / Fase D', 'subject' => 'IPA Terpadu', 'description' => 'Pendekatan pembelajaran berbasis proyek (PjBL) untuk pengamatan ekosistem sekitar.', 'download_count' => 872],
            ['pgsd' => $pgsd, 'title' => 'Panduan Bermain Sains Sederhana untuk Anak Usia Dini', 'slug' => 'panduan-bermain-sains-sederhana-untuk-anak-usia-dini', 'level' => 'PAUD / Fondasi', 'subject' => 'Pengembangan Kognitif', 'description' => 'Berisi 12 aktivitas eksplorasi air, warna, dan bunyi dengan bahan aman di ruang kelas.', 'download_count' => 640],
            ['pgsd' => $tekpen, 'title' => 'RPS & Modul Desain Pembelajaran Daring Interaktif', 'slug' => 'rps-modul-desain-pembelajaran-daring-interaktif', 'level' => 'Perguruan Tinggi', 'subject' => 'Teknologi Pembelajaran', 'description' => 'Rencana Pembelajaran Semester berbasis Outcome-Based Education (OBE) untuk 16 pertemuan.', 'download_count' => 518],
            ['pgsd' => $pgsd, 'title' => 'Instrumen Asesmen Menulis Teks Argumentasi Akademik', 'slug' => 'instrumen-asesmen-menulis-teks-argumentasi-akademik', 'level' => 'SMA / Fase E', 'subject' => 'Bahasa Indonesia', 'description' => 'Rubrik penilaian analitik dan contoh esai argumentatif untuk siswa kelas X SMA/MA.', 'download_count' => 490],
            ['pgsd' => $pgsd, 'title' => 'Modul Ajar Bilangan Pecahan Berbasis Konteks Keseharian', 'slug' => 'modul-ajar-bilangan-pecahan-berbasis-konteks-keseharian', 'level' => 'SD / Fase C', 'subject' => 'Matematika', 'description' => 'Berisi alur tujuan pembelajaran, LKPD kontekstual, dan asesmen sumatif pecahan kelas V.', 'download_count' => 765],
            ['pgsd' => $tekpen, 'title' => 'RPP Proyek Kewirausahaan Hijau untuk Sekolah Menengah', 'slug' => 'rpp-proyek-kewirausahaan-hijau-sekolah-menengah', 'level' => 'SMA / Fase F', 'subject' => 'Proyek P5', 'description' => 'Panduan proyek P5 berbasis kegiatan daur ulang dan kewirausahaan berkelanjutan.', 'download_count' => 612],
            ['pgsd' => $pgsd, 'title' => 'Bahan Tayang Sistem Peredaran Darah Manusia Interaktif', 'slug' => 'bahan-tayang-sistem-peredaran-darah-manusia-interaktif', 'level' => 'SMP / Fase D', 'subject' => 'IPA Terpadu', 'description' => 'Slide interaktif dilengkapi diagram animasi dan kuis formatif untuk kelas VIII.', 'download_count' => 708],
            ['pgsd' => $pgsd, 'title' => 'Paket Literasi Numerasi untuk Guru Kelas Awal', 'slug' => 'paket-literasi-numerasi-guru-kelas-awal', 'level' => 'SD / Fase A', 'subject' => 'Literasi & Numerasi', 'description' => 'Kumpulan kartu aktivitas hitung dan cerita bergambar untuk fase fondasi.', 'download_count' => 934],
            ['pgsd' => $pgsd, 'title' => 'Instrumen Asesmen Diagnostik Kesiapan Belajar Siswa', 'slug' => 'instrumen-asesmen-diagnostik-kesiapan-belajar-siswa', 'level' => 'SMA / Fase E', 'subject' => 'Bimbingan Konseling', 'description' => 'Angket dan lembar observasi untuk memetakan kesiapan kognitif dan sosial siswa.', 'download_count' => 452],
            ['pgsd' => $pgsd, 'title' => 'Modul Ajar Sejarah Pergerakan Kemerdekaan Indonesia', 'slug' => 'modul-ajar-sejarah-pergerakan-kemerdekaan-indonesia', 'level' => 'SMA / Fase E', 'subject' => 'Sejarah', 'description' => 'Menggunakan sumber primer dan analisis narasi sejarah untuk membangun kesadaran kebangsaan.', 'download_count' => 583],
            ['pgsd' => $pgsd, 'title' => 'Panduan Media Karton Pintar untuk Pembelajaran PAUD', 'slug' => 'panduan-media-karton-pintar-pembelajaran-paud', 'level' => 'PAUD / Fondasi', 'subject' => 'Pengembangan Motorik', 'description' => 'Langkah pembuatan media murah dari bahan bekas untuk stimulasi motorik dan warna.', 'download_count' => 691],
            ['pgsd' => $math, 'title' => 'Silabus Praktik Mengajar Terbimbing di Sekolah Mitra', 'slug' => 'silabus-praktik-mengajar-terbimbing-sekolah-mitra', 'level' => 'Perguruan Tinggi', 'subject' => 'Praktik Profesional', 'description' => 'Struktur observasi, mikro teaching, dan pendampingan dosen selama 16 minggu.', 'download_count' => 389],
            ['pgsd' => $pgsd, 'title' => 'Perangkat Ajar Menulis Puisi dan Cerpen Berbasis Pengalaman', 'slug' => 'perangkat-ajar-menulis-puisi-dan-cerpen-berbasis-pengalaman', 'level' => 'SMP / Fase D', 'subject' => 'Bahasa Indonesia', 'description' => 'Panduan menulis kreatif dengan teknik pemetaan pengalaman dan rubrik apresiasi.', 'download_count' => 547],
            ['pgsd' => $tekpen, 'title' => 'Modul Penggunaan Platform LMS untuk Guru Pemula', 'slug' => 'modul-penggunaan-platform-lms-untuk-guru-pemula', 'level' => 'Perguruan Tinggi', 'subject' => 'Teknologi Pembelajaran', 'description' => 'Tutorial pengelolaan kelas daring, unggah modul, dan analisis progres belajar.', 'download_count' => 826],
            ['pgsd' => $math, 'title' => 'Lembar Kerja Eksperimen Sederhana Listrik dan Magnet', 'slug' => 'lembar-kerja-eksperimen-listrik-dan-magnet', 'level' => 'SMP / Fase D', 'subject' => 'IPA Terpadu', 'description' => 'Lima percobaan aman dengan alat sederhana disertai lembar pengamatan dan pertanyaan reflektif.', 'download_count' => 478],
        ];

        foreach ($items as $item) {
            $program = $item['pgsd'];
            unset($item['pgsd']);

            if (! $program) {
                continue;
            }

            $path = 'materials/'.$item['slug'].'.pdf';
            Media::putSamplePdf($path, $item['title']);

            TeachingMaterial::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + [
                    'study_program_id' => $program->id,
                    'user_id' => $author->id,
                    'file_path' => $path,
                    'file_type' => 'PDF',
                    'is_published' => true,
                ]
            );
        }
    }
}
