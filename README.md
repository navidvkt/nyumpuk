# Nyumpuk

Platform manajemen akademik untuk **mahasiswa** dan **dosen wali**. Nyumpuk membantu
mahasiswa mengatur tugas (papan Kanban), mencatat waktu belajar (Study Log), dan
menerima rekomendasi prioritas dari **AI**; di sisi lain dosen dapat memantau ritme
belajar mahasiswa bimbingannya dan melakukan bimbingan **preventif** sebelum nilai ujian jatuh.

Dokumen penjelasan lengkap (struktur file, kegunaan tiap file, dan penjelasan kode)
ada di **[`agents-docs/explanation.md`](agents-docs/explanation.md)**.
Dokumen perencanaan produk ada di [`agents-docs/planning.md`](agents-docs/planning.md).

## Fitur Utama

| # | Fitur | Peran |
|---|-------|-------|
| 1 | Registrasi & login (dengan pembatasan akun nonaktif) | Publik |
| 2 | Profil & ganti kata sandi | Semua |
| 3 | Papan Kanban tugas (CRUD, drag & drop, label kesulitan) | Mahasiswa |
| 4 | Study Log (durasi, materi, tingkat kesulitan) | Mahasiswa |
| 5 | Dashboard grafik pribadi + deteksi dini (early warning) | Mahasiswa |
| 6 | AI Study Advisor (Gemini + analisis lokal) | Mahasiswa |
| 7 | Pesan bimbingan dari dosen (realtime) | Mahasiswa |
| 8 | Notifikasi lonceng (realtime) | Semua |
| 9 | Pusat pemantauan mahasiswa bimbingan | Dosen |
| 10 | Detail & riwayat belajar mahasiswa (berbasis bukti) | Dosen |
| 11 | Manajemen pengguna (buat akun, status, reset sandi, dosen wali) | Admin |
| 12 | Manajemen data master (program studi & mata kuliah) | Admin |

**Realtime** diwujudkan dengan `wire:poll` Livewire (halaman menyegarkan data sendiri
setiap beberapa detik, tanpa perlu server tambahan).

## Tumpukan Teknologi

- **PHP** 8.3+ dan **Laravel** 13
- **Livewire** 4 (komponen server-side) + Alpine.js
- **MySQL** untuk data, **SQLite in-memory** untuk pengujian
- **CSS manual** (`public/css/app.css`) — tanpa proses build (tidak perlu Node/npm)
- **Google Gemini** (opsional) untuk AI, dengan fallback lokal

## Menjalankan Proyek

```bash
# 1. Dependensi PHP
composer install

# 2. Konfigurasi (lewati jika .env sudah ada)
cp .env.example .env
php artisan key:generate

# 3. Siapkan database (pastikan MySQL aktif & database "nyumpuk" sudah dibuat)
php artisan migrate:fresh --seed

# 4. Jalankan
php artisan serve
```

Buka `http://localhost:8000`.

## Akun Demo (setelah `migrate --seed`)

Semua akun memakai kata sandi `password`.

| Peran | Email |
|-------|-------|
| Admin | `admin@nyumpuk.test` |
| Dosen | `dosen@nyumpuk.test`, `dosen2@nyumpuk.test` |
| Mahasiswa | `andi@nyumpuk.test` (berisiko tinggi), `bella@nyumpuk.test`, … |

## Pengujian

```bash
php artisan test --compact
vendor/bin/pint --dirty     # rapikan format kode PHP
```

## AI Study Advisor

Isi `GEMINI_API_KEY` (opsional) di `.env`. Bila key kosong, koneksi gagal, atau
respons tidak valid, aplikasi otomatis memakai rekomendasi lokal sehingga fitur
tetap berguna tanpa internet.
