# Panduan Desain Portal Universitas Pendidikan Nusantara (UPN)

Dokumen ini merangkum sistem desain portal UPN berdasarkan `docs/prompt-desain.md`, `design/tailwind.config.js`, dan tujuh mockup HTML di folder `design/`. Seluruh teks antarmuka menggunakan **bahasa Indonesia**. Sumber token desain adalah `design/tailwind.config.js`.

---

## 1. Gaya & Warna

### Gaya Visual
- **Resmi, modern, bersih, akademik**: dominan biru tua dengan aksen kuning emas, latar putih/abu-abu sangat lembut.
- Permukaan kartu menggunakan `bg-surface-container-lowest` (#FFFFFF) dengan border 1 px `border-outline-variant` (#CBD5E1) dan `shadow-sm`; jarak antar kartu lapang.
- Garis pemisah seksi memakai `border-outline-variant`, sedangkan penegasan identitas memakai garis emas (`border-t-4 border-gold-accent` pada footer, `border-b-4 border-gold-accent` pada header halaman, `border-b-2 border-gold-accent` pada nav aktif, `border-l-4 border-gold-accent` pada kutipan).
- Ikon: **Material Symbols Outlined** (berat 100–700), ukuran mengikuti token tipografi (umumnya `text-title-md` 18 px, `text-title-lg` 20 px, `text-headline-md` 28 px).
- Transisi: `state-change` 150 ms `ease-out` untuk hover/fokus; `surface-enter` 250 ms `cubic-bezier(0.2, 0, 0, 1)`.
- Angka, tanggal, dan jumlah unduhan memakai `tabular-nums`; mode gelap (`darkMode: 'class'`) tersedia di konfigurasi tetapi mockup menggunakan mode terang.

### Palet Warna (Token Tailwind)

| Kelompok | Token | Kode | Penggunaan |
| --- | --- | --- | --- |
| Utama | `primary` | `#0F2C59` | Top bar, hero, header halaman, footer, sidebar admin, tombol utama, teks judul |
| Utama | `on-primary` | `#FFFFFF` | Teks/icon di atas `primary` |
| Utama | `primary-hover` | `#132F5D` | Hover tombol utama, border tipis pada `primary`, bar bawah footer |
| Utama | `primary-container` | `#D8E2FF` | Teks sekunder di atas `primary`, pill jenjang, badge akreditasi, fokus ring |
| Utama | `on-primary-container` | `#0F2C59` | Teks di atas `primary-container` |
| Aksen Emas | `gold-accent` | `#E5A93C` | Badge hero, CTA aksen, menu admin aktif, garis aksen, ikon penegasan |
| Aksen Emas | `on-gold-accent` | `#191C1E` | Teks/icon di atas `gold-accent` |
| Sekunder | `secondary` | `#7E5700` | Label kategori/eyebrow, meta prodi·mapel, teks aksen gelap |
| Sekunder | `on-secondary` | `#FFFFFF` | Teks di atas `secondary` |
| Sekunder | `secondary-container` | `#FFEEDA` | Badge "Berita Utama", hover CTA emas |
| Sekunder | `on-secondary-container` | `#432C00` | Teks di atas `secondary-container` |
| Permukaan | `surface` | `#F8FAFC` | Latar halaman publik & area konten |
| Permukaan | `on-surface` | `#191C1E` | Teks utama |
| Permukaan | `surface-container-lowest` | `#FFFFFF` | Kartu, navbar, topbar, input, panel form |
| Permukaan | `surface-container-low` | `#F1F5F9` | Latar thead tabel, area dropzone, tombol sekunder |
| Permukaan | `surface-container` | `#E2E8F0` | Track progress bar |
| Permukaan | `surface-container-high` | `#CBD5E1` | Permukaan bertingkat |
| Permukaan | `on-surface-variant` | `#475569` | Teks deskripsi, metadata, label tidak aktif |
| Garis | `outline` | `#64748B` | Ikon input, pemisah vertikal, teks tanggal/ukuran berkas |
| Garis | `outline-variant` | `#CBD5E1` | Border kartu, input, tabel, dan garis pemisah |
| Status | `success` / `on-success` | `#15803D` / `#FFFFFF` | Teks tren positif, ikon/status sukses |
| Status | `success-container` / `on-success-container` | `#DCFCE7` / `#14532D` | Badge "Terbit", "Akreditasi Unggul" |
| Status | `warning` / `on-warning` | `#B45309` / `#FFFFFF` | Peringatan |
| Status | `warning-container` / `on-warning-container` | `#FEF3C7` / `#78350F` | Badge "Menunggu Review" |
| Status | `error` / `on-error` | `#BA1A1A` / `#FFFFFF` | Hover keluar, aksi hapus, pesan error |
| Status | `error-container` / `on-error-container` | `#FEE2E2` / `#7F1D1D` | Latar hover hapus, banner error |

---

## 2. Tipografi

| Peran | Font | Bobot | Token | Ukuran / Line-height | Letter-spacing |
| --- | --- | --- | --- | --- | --- |
| Display | `Crimson Text` | 700 | `display-lg` | 48 / 54 px | -0.5 px |
| Display (mobile) | `Crimson Text` | 700 | `display-lg-mobile` | 32 / 38 px | -0.25 px |
| Headline | `Crimson Text` | 700 | `headline-lg` | 36 / 44 px | -0.25 px |
| Headline (mobile) | `Crimson Text` | 700 | `headline-lg-mobile` | 28 / 34 px | 0 |
| Headline | `Crimson Text` | 700 | `headline-md` | 28 / 34 px | 0 |
| Headline | `Crimson Text` | 700 | `headline-sm` | 22 / 28 px | 0 |
| Title | `Lato` | 700 | `title-lg` | 18 / 26 px | 0 |
| Title | `Lato` | 700 | `title-md` | 16 / 24 px | 0 |
| Body | `Lato` | 400 | `body-lg` | 16 / 26 px | 0 |
| Body | `Lato` | 400 | `body-md` | 14 / 22 px | 0 |
| Body | `Lato` | 400 | `body-sm` | 12 / 18 px | 0.1 px |
| Label | `Lato` | 700 | `label-lg` | 14 / 20 px | 0.1 px |
| Label | `Lato` | 700 | `label-md` | 12 / 16 px | 0.25 px |
| Label | `Lato` | 700 | `label-sm` | 12 / 14 px | 0.3 px |
| Monospace | `Source Code Pro` | 500 | `mono-sm` | 12 / 18 px | 0 |

**Pemakaian:**
- `display-lg` untuk judul hero dan judul halaman (`bg-primary`).
- `headline-lg` / `headline-md` untuk judul seksi; `headline-md` untuk judul panel admin.
- `title-lg` untuk judul kartu (berita, perangkat ajar, prodi, fasilitas); `title-md` untuk nama pimpinan, judul pengumuman, dan baris utama tabel.
- `body-lg` untuk paragraf sambutan, isi artikel, dan deskripsi hero; `body-md` untuk deskripsi kartu dan daftar tautan footer; `body-sm` untuk metadata.
- `label-*` untuk navigasi, tombol, badge, eyebrow seksi (huruf kapital + `tracking-wider`), dan label form.
- `mono-sm` untuk info berkas (mis. `PDF · 2,4 MB`).

---

## 3. Jarak & Layout Singkat

**Skala jarak:** `xs` 4 px · `sm` 8 px · `md` 16 px · `lg` 24 px · `xl` 32 px · `2xl` 48 px · `3xl` 64 px.

**Radius:** `none` 0 · `sm` 4 px · `DEFAULT` 8 px (tombol, input) · `md` 12 px (kartu, panel) · `lg` 16 px · `full` 9999 px (pill, avatar).

**Kontainer & grid:**
- Konten publik: `max-w-7xl mx-auto px-xl` (lebar maks. 1280 px), grid 12 kolom.
- Halaman admin: sidebar tetap `w-64` (256 px) + area konten `flex-1 min-w-0` dengan topbar `px-xl py-md` dan `<main class="p-xl flex flex-col gap-xl">`.
- Seksi publik: `py-3xl` (64 px), jarak antar kartu `gap-lg` (24 px) atau `gap-xl` (32 px); header konten dalam kartu `p-lg` / `p-xl`.
- Beranda: hero `min-h-[480px]` (kolom 8/4: judul + panel sorotan), sambutan pimpinan (4/8), perangkat ajar unggulan 3 kolom, berita terbaru (8) berdampingan dengan pengumuman (4), prodi 3 kolom, fasilitas & testimoni 2 kolom, footer 4/4/4 + bar hak cipta.
- Daftar berita: header halaman `bg-primary py-2xl border-b-4 border-gold-accent`, artikel utama 6/6, grid berita 3 kolom, paginasi tengah.
- Detail berita: artikel 8 kolom + sidebar 4 kolom (berita terkait & panel CTA repositori).
- Repositori: header halaman, panel filter 12 kolom (3/2/2/2/3), hasil tampilan kartu 3 kolom atau tabel.
- Login admin: konten terpusat `max-w-md`, kartu form `p-xl`, footer tipis.
- Target responsif: tetap rapi pada **360 px (mobile)** dan **1366 px (desktop)**.

---

## 4. Komponen Utama

### A. Kerangka Publik
1. **Top Utility Bar** — `bg-primary`, kontak (`mail`, `call`) di kiri; tautan SIAKAD, Admisi, dan `Portal Admin` berikon `admin_panel_settings` berwarna emas di kanan; `py-sm`.
2. **Navbar Utama** — `sticky top-0 z-30 bg-surface-container-lowest border-b border-outline-variant shadow-sm`, logo kotak `w-11 h-11 bg-primary text-gold-accent` berikon `account_balance` + nama universitas & tagline; 6 tautan (Beranda, Profil, Program Studi, Fasilitas, Berita, Perangkat Ajar) dengan status aktif `text-primary border-b-2 border-gold-accent`.
3. **Breadcrumb** — ikon `chevron_right`, teks `body-sm`, item terakhir berwarna `gold-accent` (header halaman) atau `primary` (detail berita).
4. **Header Halaman** — `bg-primary text-on-primary py-2xl border-b-4 border-gold-accent`, breadcrumb + `display-lg` + deskripsi `body-lg` `text-primary-container`; opsional kolom pencarian di kanan.
5. **Footer Publik** — `bg-primary border-t-4 border-gold-accent`, 3 kolom: identitas & alamat/kontak, "Sistem Informasi Kampus" (SIAKAD, SPADA, Digilib, LPPM), "Layanan & Repositori"; judul kolom `gold-accent`, tautan `text-primary-container hover:text-gold-accent`; bar bawah `bg-primary-hover` berisi hak cipta & Pusat Data dan TI.

### B. Tombol & Kontrol
- **Primary**: `bg-primary text-on-primary hover:bg-primary-hover`, ikon opsional (`arrow_forward`, `save`, `login`).
- **Accent/Emas**: `bg-gold-accent text-on-gold-accent hover:bg-secondary-container` (CTA hero, "Lihat Semua Repositori", "Buka Repositori").
- **Outline/Sekunder**: `border border-on-primary text-on-primary hover:bg-primary-hover` (hero), atau `border border-outline-variant` (Reset Filter, Keluar).
- **Tertiary/Teks**: `text-on-surface-variant hover:bg-surface-container-low` (Reset form), tautan "Semua Berita" / "Baca Selengkapnya".
- **Icon Button**: `w-8 h-8` (slider, bagikan, edit/hapus) atau `w-10 h-10` (toggle tampilan kartu/tabel), fokus `ring-gold-accent` pada login.

### C. Kartu & Konten
1. **Hero Slider** — badge pill emas berikon `verified`, judul `display-lg`, deskripsi `body-lg`, dua CTA, gambar latar `opacity-35` di atas `primary`, serta panel sorotan `bg-primary-hover/90` berisi caption, indikator titik (`w-6 h-2` aktif emas, `w-2 h-2` nonaktif), dan tombol `chevron_left`/`chevron_right`.
2. **Kartu Berita (`card-elevated`)** — gambar `h-48` (beranda) atau `h-44` (daftar berita), kategori `label-sm text-secondary uppercase` + tanggal `body-sm text-outline`, judul `title-lg`, ringkasan `body-md`, tautan "Baca Selengkapnya"; artikel utama memakai layout 6/6 dengan gambar `h-80` dan badge `secondary-container`.
3. **Kartu Perangkat Ajar (`card-action`)** — pill jenjang `primary-container`, metadata berkas `mono-sm`, judul `title-lg`, baris prodi · mata pelajaran `body-sm text-secondary`, deskripsi `body-md`, footer `border-t` berisi jumlah unduhan + tombol **Unduh** berikon `download`.
4. **Kartu Program Studi (`card-interactive`)** — ikon `primary` `text-headline-md`, badge akreditasi (`success-container` untuk Unggul, `primary-container` untuk Baik Sekali), judul `title-lg`, deskripsi `body-md`, hover `border-primary`.
5. **Sambutan Pimpinan & Statistik** — potret `h-96 object-top` dengan bar nama `bg-primary` + jabatan emas; eyebrow emas/garis emas, kutipan `body-lg`, 3 metrik `headline-md tabular-nums` + keterangan `body-sm`.
6. **Kartu Fasilitas** — gambar `h-64 object-cover`, judul `title-lg`, deskripsi `body-md`.
7. **Blok Testimoni (`blockquote`)** — kutipan `body-lg`, footer `border-t` dengan avatar inisial `w-10 h-10 rounded-full` (`primary` atau `gold-accent`), nama `title-md`, dan peran `body-sm`.
8. **Panel Pengumuman & Berita Terkait** — judul `headline-md` berikon `campaign` + numeric badge `primary-container`; daftar `divide-y divide-outline-variant` berisi tanggal `label-sm text-secondary` dan judul `title-md`.
9. **Panel CTA Repositori** — `bg-primary rounded-md p-lg`, eyebrow emas, judul `headline-md`, deskripsi `body-md`, tombol emas "Buka Repositori".
10. **Panel Metrik Admin (KPI)** — `bg-surface-container-lowest rounded-md border p-lg`, label `label-md` + ikon kanan, angka `headline-lg tabular-nums`, catatan tren `body-sm` (`success` atau `on-surface-variant`).
11. **Bar Sebaran Jenjang** — label + jumlah `body-sm font-bold tabular-nums`, track `h-2.5 bg-surface-container rounded-full`, isi `primary` / `gold-accent` / `secondary`.

### D. Filter, Form & Tabel
1. **Input & Label** — label `label-md`, kontrol `rounded border border-outline-variant bg-surface-container-lowest px-md py-sm text-body-md`, placeholder `text-outline`, fokus `border-primary focus:ring-2 focus:ring-primary-container` (pencarian header halaman memakai `focus:border-gold-accent focus:ring-gold-accent`); ikon awalan di `left-md` dengan padding kiri `pl-2xl`;Kata sandi memakai ikon `lock` + tombol `visibility`/`visibility_off` di `right-md`; teks area `rows="3"`.
2. **Chip Kategori & Pill Filter** — aktif `bg-primary text-on-primary`, nonaktif `bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary`, `rounded-full px-md py-xs label-md`.
3. **Panel Filter Repositori** — kolom pencarian, select jenjang (`PAUD/TK`, `SD/MI`, `SMP/MTs`, `SMA/SMK/MA`, `Perguruan Tinggi`), select program studi, select mata pelajaran, tombol Reset (`restart_alt`), dan toggle tampilan `grid_view` / `table_rows`; ditutup dengan ringkasan hasil.
4. **Dropzone Upload Berkas** — `border-2 border-dashed border-outline-variant rounded-md bg-surface p-lg hover:border-primary`, ikon `cloud_upload` `text-headline-md text-primary`, instruksi `label-md`, keterangan format `PDF, DOCX, atau PPTX (Maks. 10 MB)` ber-`body-sm text-outline`, input file `sr-only`.
5. **Tabel (`table-standard` / `table-interactive`)** — pembungkus `overflow-x-auto rounded-md border`, header `bg-surface-container-low` dengan `label-md uppercase tracking-wider`, baris `divide-y divide-outline-variant hover:bg-surface-container-low`, sel `px-md py-md`, kolom aksi kanan berisi tombol ikon `edit` (hover `primary-container`) dan `delete` (hover `error-container text-error`).
6. **Badge Status** — `rounded-full px-sm py-xs label-sm`: `primary-container` (jenjang, "Entri Baru"), `secondary-container` ("Berita Utama"), `success-container` ("Terbit", "Akreditasi Unggul"), `warning-container` ("Menunggu Review").
7. **Paginasi** — tombol "Sebelumnya"/"Berikutnya" dan nomor halaman `w-10 h-10 rounded`, halaman aktif `bg-primary text-on-primary`, nonaktif `text-outline cursor-not-allowed`, `gap-sm`, rata tengah.

### E. Panel Admin
1. **Sidebar Admin** — `w-64 bg-primary text-on-primary border-r border-primary-hover`, brand `Panel Admin UPN` berikon `account_balance` di kotak emas `w-10 h-10`, 10 menu wajib: **Dashboard** (`dashboard`), **Berita** (`newspaper`), **Pengumuman** (`campaign`), **Perangkat Ajar** (`folder_open`), **Program Studi** (`school`), **Fasilitas** (`apartment`), **Hero Slider** (`view_carousel`), **Testimoni** (`format_quote`), **Tautan** (`link`), **Pengguna** (`group`). Item aktif `bg-gold-accent text-on-gold-accent`; item lain `text-primary-container hover:bg-primary-hover hover:text-on-primary`; `px-md py-sm rounded gap-md label-lg`; bagian bawah memuat tautan "Lihat Portal Publik" (`open_in_new`).
2. **Topbar Admin** — judul halaman `headline-md` + subjudul `body-sm` di kiri; avatar inisial `w-9 h-9 rounded-full bg-primary`, nama peran, dan tombol "Keluar" (`logout`, hover `border-error text-error`) di kanan.
3. **Login Admin** — header brand terpusat (kotak `w-16 h-16 bg-primary text-gold-accent`), kartu `max-w-md p-xl` berisi judul `title-lg`, form email institusi & kata sandi, "Ingat sesi saya" + "Lupa kata sandi?", tombol penuh "Masuk ke Dashboard", tautan "Kembali ke Beranda Portal", dan footer hak cipta minimal.
4. **Form & Tabel Kelola Perangkat Ajar** — form di atas tabel dalam panel terpisah: judul, mata pelajaran, program studi, jenjang, deskripsi singkat, dan upload berkas; aksi "Reset" + "Simpan Perangkat Ajar"; tabel di bawah memuat judul & mapel, prodi, jenjang, jumlah unduhan, serta aksi edit/hapus dan pencarian tabel di kanan header.

---

## 5. Catatan Implementasi
- Salin token dari `design/tailwind.config.js` ke konfigurasi Tailwind proyek Laravel agar kelas (`bg-primary`, `text-on-surface`, `text-headline-lg`, `duration-state-change`, dll.) konsisten di seluruh Blade.
- Aset gambar tersedia di `design/images/` (`hero_kampus.jpg`, `rektor_portrait.jpg`, `berita_wisuda.jpg`, `berita_riset.jpg`, `fasilitas_perpustakaan.jpg`, `fasilitas_lab.jpg`); saat implementasi, unggah melalui `Storage::disk()` sesuai `FILESYSTEM_DISK`.
- Jaga aksesibilitas: `aria-label` pada ikon/tombol, `aria-hidden="true"` pada ikon dekoratif, `sr-only` untuk label tersembunyi, `focus-visible` pada kontrol interaktif, dan kontras teks sesuai pasangan `on-*` masing-masing warna.
