<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('email', 'admin@upn.ac.id')->first() ?? User::factory()->admin()->create();

        $items = [
            [
                'type' => 'berita',
                'title' => 'Rapat Senat Terbuka Wisuda Periode II Kukuhkan 1.420 Lulusan',
                'slug' => 'rapat-senat-terbuka-wisuda-periode-ii-kukuhkan-1420-lulusan',
                'excerpt' => 'Universitas Pendidikan Nusantara resmi mengukuhkan 1.420 lulusan sarjana, magister, dan doktor yang siap memperkuat mutu pendidikan nasional.',
                'content' => "BANDUNG — Universitas Pendidikan Nusantara (UPN) secara resmi mengukuhkan sebanyak 1.420 lulusan pada Rapat Senat Terbuka Wisuda Periode II Tahun Akademik 2026/2027 yang diselenggarakan di Auditorium Utama Nusantara. Para lulusan terdiri atas 1.120 sarjana pendidikan, 245 magister, dan 55 doktor dari berbagai bidang keilmuan.\n\nDalam pidato akademiknya, Rektor UPN Prof. Dr. Hendra Kusuma, M.Pd. menekankan bahwa tantangan pendidikan abad ke-21 menuntut pendidik yang tidak hanya menguasai substansi keilmuan, tetapi juga adaptif terhadap pemanfaatan teknologi pembelajaran digital dan desain kurikulum yang berpusat pada peserta didik.\n\n\"Gelar akademik yang saudara sandang hari ini merupakan amanah intelektual untuk terus berkontribusi bagi kemajuan literasi dan kualitas pengajaran di seluruh penjuru Tanah Air.\"\n\nPada kesempatan yang sama, universitas memberikan penghargaan khusus kepada 18 lulusan terbaik dengan predikat Cum Laude yang turut berkontribusi menyusun perangkat ajar terbuka di Repositori Perangkat Ajar UPN selama masa studi mereka.",
                'image_path' => 'images/berita_wisuda.jpg',
                'published_at' => Carbon::parse('2026-12-24'),
            ],
            [
                'type' => 'berita',
                'title' => 'Tim Peneliti UPN Kembangkan Asisten Kurikulum Berbasis AI',
                'slug' => 'tim-peneliti-upn-kembangkan-asisten-kurikulum-berbasis-ai',
                'excerpt' => 'Inovasi ini membantu guru menyusun modul ajar diferensiasi sesuai capaian pembelajaran Kurikulum Merdeka.',
                'content' => "Tim peneliti Fakultas Ilmu Pendidikan Universitas Pendidikan Nusantara mengembangkan asisten kurikulum berbasis kecerdasan buatan untuk membantu guru menyusun modul ajar yang adaptif.\n\nSistem ini memetakan capaian pembelajaran, kebutuhan siswa, dan konteks lokal sekolah sehingga guru dapat menghasilkan rancangan pembelajaran yang lebih relevan.\n\nPrototipe telah diuji di 12 sekolah mitra dengan hasil positif pada efisiensi perencanaan pembelajaran.",
                'image_path' => 'images/berita_riset.jpg',
                'published_at' => Carbon::parse('2026-12-19'),
            ],
            [
                'type' => 'berita',
                'title' => 'UPN Gandeng 45 Sekolah Mitra untuk Program Praktik Mengajar',
                'slug' => 'upn-gandeng-45-sekolah-mitra-untuk-program-praktik-mengajar',
                'excerpt' => 'Mahasiswa semester tujuh akan mengikuti pendampingan intensif di sekolah mitra Jawa Barat.',
                'content' => "Universitas Pendidikan Nusantara menandatangani nota kesepahaman dengan 45 sekolah mitra di Jawa Barat untuk program praktik mengajar.\n\nProgram ini memberikan pengalaman mengajar autentik, supervisi dosen pembimbing, dan penguatan kompetensi pedagogi mahasiswa.",
                'image_path' => 'images/fasilitas_lab.jpg',
                'published_at' => Carbon::parse('2026-12-08'),
            ],
            [
                'type' => 'pengumuman',
                'title' => 'Jadwal Herregistrasi Mahasiswa Semester Genap 2026/2027',
                'slug' => 'jadwal-herregistrasi-mahasiswa-semester-genap-2026-2027',
                'excerpt' => 'Herregistrasi semester genap dibuka 5-15 Januari 2027 melalui SIAKAD.',
                'content' => "Herregistrasi mahasiswa aktif semester genap Tahun Akademik 2026/2027 dilaksanakan pada 5-15 Januari 2027 melalui SIAKAD.\n\nMahasiswa wajib menyelesaikan administrasi sebelum mengisi KRS. Informasi lebih lanjut dapat menghubungi Biro Administrasi Akademik.",
                'image_path' => 'images/hero_kampus.jpg',
                'published_at' => Carbon::parse('2026-12-26'),
            ],
            [
                'type' => 'pengumuman',
                'title' => 'Pendaftaran Beasiswa Unggulan Nusantara Gelombang I',
                'slug' => 'pendaftaran-beasiswa-unggulan-nusantara-gelombang-i',
                'excerpt' => 'Beasiswa Unggulan Nusantara dibuka untuk mahasiswa berprestasi dan berkomitmen pengabdian.',
                'content' => "Pendaftaran Beasiswa Unggulan Nusantara Gelombang I dibuka mulai 2 Januari 2027.\n\nBeasiswa ditujukan bagi mahasiswa aktif dengan prestasi akademik dan rekam jejak pengabdian masyarakat. Dokumen pendaftaran diunggah melalui portal beasiswa kampus.",
                'image_path' => 'images/hero_kampus.jpg',
                'published_at' => Carbon::parse('2026-12-21'),
            ],
        ];

        foreach ($items as $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['user_id' => $author->id]
            );
        }
    }
}
