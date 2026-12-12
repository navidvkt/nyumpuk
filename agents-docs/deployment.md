# Panduan Deploy Nyumpuk

Panduan memasang **Nyumpuk** ke **Vercel** (runtime komunitas `vercel-php`) dengan
basis data di **Supabase (PostgreSQL)**. Keduanya **gratis dan tanpa kartu kredit**.

> Catatan: paket gratis Vercel **Hobby** hanya untuk **personal / non-komersial**.
> Cocok untuk tugas kuliah; jangan untuk situs komersial.

Hasil akhir: **https://nyumpuk.vercel.app**

---

## Mengapa perlu Supabase (dan region sama)

Vercel bersifat *serverless*: sistem berkasnya sementara, dan fungsinya punya batas waktu.
Karena itu:
- **Basis data** ditaruh di Supabase PostgreSQL (bukan SQLite).
- **Sesi, cache, dan tampilan terkompilasi** memakai database atau folder `/tmp`.
- **Penting:** fungsi Vercel harus dijalankan di **region yang sama/dekat** dengan
  database. Bila tidak, setiap query bisa lambat (~0,6 detik) sehingga halaman
  terasa sangat lambat. Supabase ada di **Singapore**, jadi kita set fungsi ke
  **`sin1`** (lihat `vercel.json` → `"regions": ["sin1"]`).

---

## Berkas deploy di repositori

| Berkas | Fungsi |
| --- | --- |
| `api/index.php` | Titik masuk serverless; meneruskan ke `public/index.php`. |
| `vercel.json` | Runtime PHP, rute statis, region `sin1`, dan variabel non-rahasia (cache `/tmp`). |
| `.vercelignore` | Berkas yang tidak diunggah (vendor, `.env`, dokumen). |
| `bootstrap/app.php` | `trustProxies(at: '*')` — agar HTTPS/host benar di balik proxy Vercel. |

---

## Langkah 1 — Siapkan Supabase

1. Buat proyek di <https://supabase.com> (gratis, tanpa kartu).
2. Dari **Project Settings → Database → Connection string → Session/Transaction pooler**, catat:
   - `DB_HOST` = `aws-0-<region>.pooler.supabase.com`
   - `DB_PORT` = `6543` (transaction pooler — cocok untuk serverless; lebih cepat dari 5432)
   - `DB_DATABASE` = `postgres`
   - `DB_USERNAME` = `postgres.<project-ref>`
   - `DB_PASSWORD` = kata sandi database
   - `DB_SSLMODE` = `require`

## Langkah 2 — Impor ke Vercel

1. Masuk <https://vercel.com> (gratis, tanpa kartu) → **Add New → Project**.
2. Impor repo GitHub **`navidvkt/nyumpuk`**. Vercel membaca `vercel.json`. Framework: **Other**.

## Langkah 3 — Environment Variables (Project Settings)

Isi untuk **Production** (nilai rahasia — jangan masukkan ke `vercel.json`):

```
APP_KEY=base64:...           # dari: php artisan key:generate --show
APP_URL=https://<proyek>.vercel.app

DB_CONNECTION=pgsql
DB_HOST=aws-0-<region>.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<password-database>
DB_SSLMODE=require
```

Variabel lain (`APP_ENV`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, region,
path cache `/tmp`, `trustProxies`) **sudah otomatis** dari `vercel.json` / kode.

## Langkah 4 — Migrasi basis data

Vercel tidak menyediakan shell. Jalankan migrasi **dari komputer** dengan `.env.production`
yang menunjuk ke Supabase:

```bash
php artisan migrate --seed --env=production --force
```

## Langkah 5 — Deploy

Tekan **Deploy** di Vercel (atau `vercel --prod`). Setiap `git push` ke `main` akan
otomatis men-deploy ulang.

---

## Hal yang perlu diperhatikan

- **Cold start.** Permintaan pertama setelah lama menganggur bisa lambat beberapa detik.
- **Region wajib sama.** Bila database pindah region, ubah `"regions"` di `vercel.json`
  agar tetap dekat (mis. `["sin1"]` untuk Singapore).
- **Batas unggahan ±4,5 MB** per permintaan (batas fungsi serverless). Nyumpuk tidak
  memakai unggah berkas, jadi aman.
- **Runtime.** `vercel-php@0.9.0` memakai PHP 8.5. Bila ada kendala, turunkan ke
  `vercel-php@0.8.0` (PHP 8.4) di `vercel.json`.
- **Sesi di database.** `SESSION_DRIVER=database` aman karena disk Vercel tidak permanen.

---

## Akun demo (setelah `migrate --seed`)

Sandi semua: `password`.

| Peran | Email |
|-------|-------|
| Admin | `admin@nyumpuk.test` |
| Dosen | `dosen@nyumpuk.test`, `dosen2@nyumpuk.test` |
| Mahasiswa | `andi@nyumpuk.test` (berisiko), `bella@nyumpuk.test`, … |

---

*Lihat juga `explanation.md` (struktur & penjelasan kode) dan `planning.md` (latar belakang produk).*
