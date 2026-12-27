# Aturan proyek
Peran: kamu pengembang Laravel senior.
Sumber kebenaran: docs/PRD.md. Jangan menambah fitur di luar PRD.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) & PostgreSQL (produksi).

Aturan:
- Gunakan Eloquent, migration, seeder, Form Request, dan Policy.
- Hindari raw SQL, backtick MySQL, dan fungsi khusus MySQL; gunakan `whereLike` untuk pencarian.
- Jangan menulis kredensial di kode; gunakan `.env`.
- Unggah gambar dan dokumen menggunakan `Storage::disk()` sesuai `FILESYSTEM_DISK`, bukan path lokal tetap.
- Kerjakan per tahap. Sebelum mengubah kode, tampilkan rencana.
- Setelah selesai, jalankan pengujian dan laporkan berkas yang berubah.