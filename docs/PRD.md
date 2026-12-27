# PRD Portal Institusi Universitas Pendidikan Nusantara (UPN)

## 1. Latar belakang dan tujuan
Portal profil resmi Universitas Pendidikan Nusantara sebagai pusat informasi akademik, profil kampus, dan repositori perangkat ajar yang kontennya dikelola oleh admin dan editor.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, guru/dosen, orang tua, mitra
- Editor: mengelola berita, pengumuman, dan repositori perangkat ajar
- Admin: mengelola seluruh konten, repositori perangkat ajar, dan pengguna

## 3. Fitur publik
- Beranda: hero slider, sambutan pimpinan, berita terbaru, pengumuman, cuplikan perangkat ajar unggulan, testimoni, footer berisi tautan sistem informasi
- Profil: visi, misi, dan sejarah singkat
- Program studi: daftar dan detail program studi
- Fasilitas: daftar dan detail fasilitas kampus
- Berita dan pengumuman: daftar, pencarian, dan halaman detail dengan slug unik
- Repositori perangkat ajar (modul khusus): daftar perangkat ajar dengan filter jenjang/mata pelajaran/program studi, pencarian judul, halaman detail, dan tombol unduh berkas beserta penghitung jumlah unduhan

## 4. Fitur admin
- Login dan logout (tanpa registrasi publik)
- Dashboard ringkasan data (jumlah berita, prodi, perangkat ajar, total unduhan)
- CRUD hero slider, sambutan pimpinan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, tautan sistem informasi, dan pengguna
- CRUD repositori perangkat ajar (judul, slug, program studi, jenjang, deskripsi, unggah berkas PDF/DOCX/PPTX, status publikasi)

## 5. Hak akses
- Admin: akses penuh ke semua modul termasuk manajemen pengguna
- Editor: hanya mengelola berita, pengumuman, dan repositori perangkat ajar

## 6. Data
- users (id, name, email, password, role)
- posts (id, user_id, type [berita/pengumuman], title, slug, excerpt, content, image_path, published_at)
- pages (id, key, title, slug, content, image_path)
- study_programs (id, name, slug, degree, description, image_path)
- facilities (id, name, slug, description, image_path)
- hero_slides (id, title, subtitle, image_path, button_text, button_url, order)
- testimonials (id, name, role, content, avatar_path)
- site_links (id, label, url, category, order)
- teaching_materials (id, user_id, study_program_id, title, slug, level, subject, description, file_path, file_type, download_count, is_published)

## 7. Kebutuhan non-fungsional
- Responsif di layar 360 px (mobile) dan 1366 px (desktop)
- Validasi di sisi server (Form Request)
- Proteksi CSRF, hash password, pembatasan percobaan login
- Paginasi pada daftar berita, pengumuman, dan perangkat ajar
- Slug unik pada konten publik
- Unggah berkas melalui Laravel Storage disk dari konfigurasi (`public` lokal / `s3` Supabase)

## 8. Teknologi
- Laravel 13, Blade, Tailwind CSS, Alpine.js
- Database: MySQL (lokal), portabel ke PostgreSQL (Supabase)
- Gunakan Eloquent ORM, hindari raw SQL atau fungsi khusus MySQL

## 9. Di luar lingkup
- PMB online, SIAKAD, sistem pembayaran UKT, forum diskusi

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Pengunjung dapat mencari dan memfilter perangkat ajar serta mengunduh berkas; nilai `download_count` bertambah
- Editor ditolak (HTTP 403) saat mengakses halaman manajemen pengguna
- Tampilan rapi dan tidak terpotong pada lebar 360 px dan 1366 px
- Minimal 5 feature test lulus saat menjalankan `php artisan test`
