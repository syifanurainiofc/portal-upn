# Prompt Backend — Portal UPN 

Kerjakan backend secara bertahap. Tampilkan rencana terlebih dahulu sebelum mengubah kode di setiap tahap.

## Tahap 1 — Database, Model, Relasi, Factory, dan Seeder
- Buat migration, model, relasi Eloquent, factory, dan seeder yang idempoten (`updateOrCreate`) untuk seluruh tabel utama:
  - `users` (dengan kolom `role`: `admin` atau `editor`)
  - `posts` (berita dan pengumuman, relasi ke `users`)
  - `pages` (halaman profil/statis)
  - `study_programs` (program studi)
  - `facilities` (fasilitas kampus)
  - `hero_slides` (banner beranda)
  - `testimonials` (testimoni)
  - `site_links` (tautan terkait)
  - `teaching_materials` (repositori perangkat ajar khusus Project 10, relasi ke `study_programs`)
- Pada `UserSeeder`, baca kredensial akun admin awal dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` (jangan hardcode password di kode).
- Selaraskan `.env.example` dengan variabel `ADMIN_EMAIL`, `ADMIN_PASSWORD`, dan `FILESYSTEM_DISK=public`.
- Verifikasi dengan `php artisan migrate:fresh --seed` dan `php artisan test`.

## Tahap 2 — Autentikasi, Role, Middleware, Policy, dan Feature Test
- Implementasikan autentikasi login dan logout **tanpa registrasi publik**:
  - `GET /login`, `POST /login` (dengan rate limit / throttle per email+IP), `POST /logout`
  - Regenerasi session saat login, invalidate session saat logout.
- Buat middleware `EnsureUserHasRole` dengan alias `role` di `bootstrap/app.php`.
- Terapkan pembagian hak akses (Policy & middleware):
  - **Admin**: akses penuh ke semua modul, termasuk manajemen pengguna (`UserPolicy`) dan perangkat ajar (`TeachingMaterialPolicy`).
  - **Editor**: hanya diizinkan mengelola berita dan pengumuman (`PostPolicy`), dan mendapat **HTTP 403** saat mengakses `/admin/users` atau modul khusus admin.
- Buat skeleton dashboard (`/admin`) dan daftar pengguna read-only (`/admin/users`) untuk pengujian akses.
- Buat minimal 5 Feature Test (`RefreshDatabase`), wajib mencakup bukti **editor mendapat HTTP 403** di manajemen pengguna.
- Verifikasi dengan `php artisan test`.

## Tahap 3 — CRUD Admin, Upload/Unduh File, dan Integrasi Data Publik
- Lengkapi CRUD admin untuk seluruh modul (`posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`, `users`, dan `teaching_materials`).
- Gunakan Form Request untuk validasi, paginasi pada daftar data, generator slug unik, dan pencarian menggunakan `whereLike`.
- Gunakan disk penyimpanan dari konfigurasi (`FILESYSTEM_DISK=public` melalui `Storage`) untuk unggah gambar dan file perangkat ajar (`teaching_materials`), serta sediakan fitur unduh file perangkat ajar.
- Ganti seluruh data contoh/dummy pada halaman publik agar membaca langsung dari database MySQL.
- Jalankan pengujian akhir dengan `php artisan test` dan pastikan seluruh feature test lulus.
