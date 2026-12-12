# Nyumpuk

**Nyumpuk** adalah aplikasi web manajemen akademik untuk **mahasiswa** dan **dosen wali**.
Mahasiswa dapat mengatur tugas di papan Kanban, mencatat waktu belajar, dan menerima
rekomendasi prioritas dari AI. Dosen wali dapat memantau ritme belajar mahasiswa
bimbingannya dan melakukan bimbingan preventif sebelum nilai ujian jatuh.

Aplikasi sudah berjalan di produksi:

- **Situs:** https://nyumpuk.bynavid.my.id
- **Repositori:** https://github.com/navidvkt/nyumpuk

---

## Fitur Utama

| # | Fitur | Peran |
|---|-------|-------|
| 1 | Registrasi, login, logout, dan pembatasan akun nonaktif | Publik |
| 2 | Lupa kata sandi (kirim tautan, atur ulang kata sandi) | Publik |
| 3 | Profil, ganti kata sandi, dan tombol lihat kata sandi | Semua |
| 4 | Papan Kanban tugas (tambah, ubah, hapus, drag dan drop, label kesulitan) | Mahasiswa |
| 5 | Pencarian dan filter tingkat kesulitan tugas | Mahasiswa |
| 6 | Study Log (durasi belajar, materi, tanggal, tingkat kesulitan) | Mahasiswa |
| 7 | Beranda dengan grafik tren belajar dan status tugas | Mahasiswa |
| 8 | Deteksi dini risiko belajar (early warning) | Mahasiswa |
| 9 | AI Study Advisor (Gemini dengan fallback analisis lokal) | Mahasiswa |
| 10 | Kotak pesan bimbingan dari dosen (pembaruan otomatis) | Mahasiswa |
| 11 | Notifikasi lonceng (pembaruan otomatis) | Semua |
| 12 | Pusat pemantauan mahasiswa bimbingan | Dosen |
| 13 | Detail mahasiswa: daftar tugas, riwayat belajar, grafik, status risiko | Dosen |
| 14 | Kirim pesan bimbingan dan notifikasi ke mahasiswa | Dosen |
| 15 | Manajemen pengguna (buat akun, aktif atau nonaktif, reset sandi, dosen wali) | Admin |
| 16 | Manajemen data master (program studi dan mata kuliah) | Admin |

**Realtime** diwujudkan dengan `wire:poll` dari Livewire, sehingga halaman menyegarkan
datanya sendiri tanpa perlu WebSocket atau server tambahan.

Fitur standar web yang sudah tersedia: halaman error kustom (403, 404, 419, 500, 503),
meta deskripsi dan Open Graph, `robots.txt`, `sitemap.xml`, favicon, tombol lihat kata
sandi, konfirmasi tindakan berbahaya, penjagaan klik ganda, dan label aksesibilitas.

---

## Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| Bahasa | PHP 8.3 atau lebih baru |
| Framework | Laravel 13 |
| Antarmuka | Livewire 4, Alpine.js, CSS manual (tanpa build step) |
| Basis data | MySQL (produksi memakai PostgreSQL Supabase) |
| AI | Google Gemini API (opsional), dengan fallback lokal |
| Pengujian | PHPUnit 12 |
| Deployment | Vercel (runtime `vercel-php`) dan Supabase |

Tidak diperlukan Node.js atau npm karena seluruh CSS ditulis manual di
`public/css/app.css` dan JavaScript memakai bawaan Livewire.

---

## Tangkapan Layar

### Halaman masuk

![Halaman masuk Nyumpuk](docs/screenshots/login.jpg)

### Beranda mahasiswa

![Beranda mahasiswa](docs/screenshots/beranda-mahasiswa.jpg)

### Papan tugas (Kanban)

![Papan tugas](docs/screenshots/papan-tugas.jpg)

### Pemantauan dosen

![Pemantauan dosen](docs/screenshots/pemantauan-dosen.jpg)

---

## Cara Instalasi

### Prasyarat

1. **PHP 8.3** atau lebih baru, beserta ekstensi `pdo`, `mbstring`, `openssl`, `xml`, `ctype`, `json`, dan `tokenizer`.
2. **Composer** untuk memasang dependensi PHP.
3. **MySQL** (disarankan) atau database lain yang didukung Laravel.

### Langkah instalasi

```bash
# 1. Ambil kode proyek
git clone https://github.com/navidvkt/nyumpuk.git
cd nyumpuk

# 2. Pasang dependensi PHP
composer install

# 3. Salin berkas konfigurasi
cp .env.example .env

# 4. Buat kunci aplikasi
php artisan key:generate
```

Buka `.env` lalu sesuaikan bagian database:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nyumpuk
DB_USERNAME=root
DB_PASSWORD=
```

Buat database kosong bernama `nyumpuk` di MySQL, lalu jalankan migrasi dan data contoh:

```bash
php artisan migrate --seed
```

> Pintasan: `composer setup` menjalankan `composer install`, menyalin `.env`,
> membuat kunci aplikasi, lalu menjalankan migrasi beserta seeder.
> Tetap siapkan database lebih dulu.

---

## Cara Menjalankan Project

```bash
php artisan serve
```

Buka **http://localhost:8000** di peramban.

Perintah pendukung:

```bash
php artisan migrate:fresh --seed   # bangun ulang database dan isi data contoh
php artisan test                   # jalankan seluruh pengujian
vendor/bin/pint                    # rapikan format kode PHP
```

### Akun demo (setelah `--seed`)

Semua akun memakai kata sandi `password`.

| Peran | Email |
|-------|-------|
| Admin | `admin@nyumpuk.test` |
| Dosen | `dosen@nyumpuk.test`, `dosen2@nyumpuk.test` |
| Mahasiswa berisiko | `andi@nyumpuk.test` |
| Mahasiswa aman | `bella@nyumpuk.test` |

---

## Integrasi AI (Opsional)

Isi `GEMINI_API_KEY` di `.env` untuk memakai Google Gemini:

```dotenv
GEMINI_API_KEY=isi-kunci-di-sini
GEMINI_MODEL=gemini-2.5-flash
```

Bila kunci kosong, koneksi gagal, atau respons tidak valid, aplikasi otomatis memakai
analisis lokal dari data tugas dan Study Log, sehingga fitur AI tetap berguna tanpa
internet.

---

## Struktur Proyek Singkat

```text
app/
  Http/Controllers/        Controller login, registrasi, lupa kata sandi
  Livewire/                Komponen halaman (mahasiswa, dosen, admin, bersama)
  Models/                  Model Eloquent
  Services/                Analitik mahasiswa dan layanan AI
routes/web.php             Daftar route dan pembatasan peran
resources/views/           Tampilan Blade dan komponen
public/css/app.css         Seluruh gaya antarmuka
public/js/ui.js            Perilaku kecil (lihat kata sandi, cegah klik ganda)
database/                  Migrasi, factory, dan seeder
tests/                     Pengujian fitur dan unit
```

---

## Dokumentasi Tambahan

- [`agents-docs/explanation.md`](agents-docs/explanation.md) - penjelasan struktur berkas dan kode.
- [`agents-docs/deployment.md`](agents-docs/deployment.md) - panduan deploy ke Vercel dan Supabase.
- [`agents-docs/planning.md`](agents-docs/planning.md) - perencanaan produk.

---

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran. Silakan dipelajari dan dikembangkan
lebih lanjut.
