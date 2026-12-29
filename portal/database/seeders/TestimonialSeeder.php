<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Siti Rahmawati, S.Pd.',
                'role' => 'Alumni PGSD 2022 — Guru Penggerak Kota Bandung',
                'content' => 'Repositori perangkat ajar UPN sangat membantu kami di sekolah mitra dalam menyusun modul Kurikulum Merdeka yang teruji secara pedagogis.',
                'avatar_path' => null,
            ],
            [
                'name' => 'Adi Pratama, M.Pd.',
                'role' => 'Alumni Pendidikan Matematika — Kepala Sekolah Mitra',
                'content' => 'Pengalaman praktik di laboratorium microteaching membekali saya kepercayaan diri penuh sejak hari pertama mengajar di kelas.',
                'avatar_path' => null,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::query()->updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
