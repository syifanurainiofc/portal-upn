<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        return view('public.profil', [
            'profil' => [
                'visi' => 'Menjadi universitas pendidikan unggul yang menghasilkan pendidik, tenaga kependidikan, dan inovator pembelajaran berkarakter Nusantara pada tingkat nasional tahun 2035.',
                'misi' => [
                    'Menyelenggarakan pendidikan tinggi kependidikan yang bermutu, inklusif, dan berbasis riset.',
                    'Mengembangkan penelitian dan inovasi pembelajaran yang memberi manfaat bagi sekolah dan masyarakat.',
                    'Melaksanakan pengabdian kepada masyarakat untuk penguatan ekosistem pendidikan.',
                    'Membangun tata kelola kampus yang profesional, kolaboratif, dan berintegritas.',
                ],
                'sejarah' => [
                    'Universitas Pendidikan Nusantara (UPN) berdiri sebagai lembaga pendidikan tinggi yang berkomitmen memajukan kualitas pendidikan Indonesia melalui penyiapan pendidik profesional.',
                    'Seiring perkembangan kebutuhan pendidikan nasional, UPN memperluas program studi, memperkuat budaya riset, serta membangun kemitraan dengan sekolah dan lembaga pendidikan.',
                    'Saat ini UPN mengembangkan portal akademik dan repositori perangkat ajar terbuka untuk mendukung kolaborasi pembelajaran bagi guru, dosen, dan mahasiswa di berbagai daerah.',
                ],
            ],
        ]);
    }
}
