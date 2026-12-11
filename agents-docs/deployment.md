# Panduan Deploy Nyumpuk

Panduan langkah demi langkah untuk menaruh Nyumpuk online secara **gratis dan tanpa kartu kredit**.
Database memakai **Supabase (PostgreSQL)**. Aplikasinya ditaruh di **web host PHP** (pilih salah satu di Bagian 3).

> **Ringkasnya:** Vercel tidak dipakai (tidak mendukung PHP/Laravel). Supabase dipakai sebagai **database saja**.

---

## Bagian 1 — Siapkan database Supabase (gratis, tanpa kartu)

1. Buka **https://supabase.com** lalu **Sign up** (bisa pakai akun GitHub). Tidak perlu kartu kredit.
2. **New project**:
   - **Name**: `nyumpuk`
   - **Database Password**: buat password kuat → **SIMPAN baik-baik** (dibutuhkan nanti).
   - **Region**: pilih **Southeast Asia (Singapore)** agar dekat dengan pengguna & host.
3. Setelah proyek jadi, buka **Project Settings → Database → Connection String**.
4. Pilih tab **Session pooler** (bukan "Direct connection", karena direct sering tanpa IPv4).
   Contoh bentuknya:
   ```
   postgresql://postgres.abcdwxyz:PASSWORD@aws-0-ap-southeast-1.pooler.supabase.com:5432/postgres
   ```
5. Dari string itu, catat nilai berikut untuk Bagian 2:

   | Nilai | Contoh |
   |-------|--------|
   | `DB_HOST` | `aws-0-ap-southeast-1.pooler.supabase.com` |
   | `DB_PORT` | `5432` |
   | `DB_DATABASE` | `postgres` |
   | `DB_USERNAME` | `postgres.abcdwxyz` |
   | `DB_PASSWORD` | password yang kamu buat tadi |

> Catatan: proyek gratis Supabase **di-pause bila 1 minggu tidak ada aktivitas**. Kalau nanti app dibuka lagi setelah lama, buka dashboard Supabase dan klik **Restore**.

---

## Bagian 2 — Siapkan file produksi & kirim tabel ke Supabase

Di komputermu (folder proyek):

1. Salin template:
   ```bash
   cp .env.production.example .env.production
   ```
2. Buka `.env.production` dan isi:
   - `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD` sesuai catatan Bagian 1.
   - `APP_URL` = alamat website nanti (isi setelah tahu alamatnya).
3. Buat kunci aplikasi sekali:
   ```bash
   php artisan key:generate --show
   ```
   Salin hasilnya ke baris `APP_KEY=` di `.env.production`.
4. Buat semua tabel + data contoh di Supabase:
   ```bash
   php artisan migrate --seed --env=production
   ```

> `.env.production` **tidak** ikut ke GitHub (aman, sudah masuk `.gitignore`).

---

## Bagian 3 — Taruh aplikasi di web host (pilih satu)

Semua opsi men-deploy **dari GitHub**, jadi lebih dulu **push kode ke GitHub**:

```bash
git add .
git commit -m "Siap deploy"
git branch -M main
git remote add origin https://github.com/USERNAME/nyumpuk.git   # ganti USERNAME
git push -u origin main
```

### Opsi A — Abasthan (paling mudah, tanpa kartu) — REKOMENDASI
1. Buka **https://abasthan.com**, **Sign in with GitHub**.
2. **New app → PHP**, pilih repo `nyumpuk`, PHP **8.3**.
3. Isi:
   - **Build command**: `composer install --no-dev --optimize-autoloader`
   - **Public directory / root**: `public`
4. Tambahkan **Environment Variables** (lihat Bagian 4).
5. **Deploy**. Kamu dapat alamat seperti `https://nyumpuk.abasthan.app`.
6. Setelah punya alamat, perbarui `APP_URL` di variabel host **dan** di `.env.production`.

> Free plan tidur setelah ±90 menit tanpa kunjungan; kunjungan pertama butuh beberapa detik untuk bangun.

### Opsi B — Render (Docker, tanpa kartu untuk tier gratis)
1. Buka **https://render.com**, sign up dengan GitHub.
2. **New → Web Service**, hubungkan repo `nyumpuk`.
3. **Language/Runtime**: **Docker**. **Instance type**: **Free**.
4. Tambahkan **Environment Variables** (Bagian 4). Jangan pakai Postgres Render (pakai Supabase).
5. Deploy. Alamat seperti `https://nyumpuk.onrender.com`.

> Render menyiapkan host Laravel lewat **Dockerfile**. Kalau memilih opsi ini, minta saya buatkan `Dockerfile`-nya.
> Catatan: Render kadang meminta verifikasi kartu saat membuat web service.

### Opsi C — Alwaysdata (PHP + SSH, tanpa kartu)
1. Daftar di **https://www.alwaysdata.com** (free plan).
2. **Web → Sites → Add a site**: pilih tipe **PHP 8**, arahkan **root** ke folder `public`.
3. Masuk lewat SSH/SFTP, unggah kode proyek (bisa pakai `git clone`).
4. Jalankan:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --seed
   ```
5. Buat file `.env` di server (isi sama seperti `.env.production`).

---

## Bagian 4 — Environment Variables di host

Tempel daftar ini di dashboard host (nilai mengikuti `.env.production` milikmu):

```
APP_NAME=Nyumpuk
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:... (hasil key:generate)
APP_URL=https://alamat-website-kamu
APP_LOCALE=id

DB_CONNECTION=pgsql
DB_HOST=...supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.xxxx
DB_PASSWORD=....
DB_SSLMODE=require

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

GEMINI_API_KEY=
GEMINI_MODEL=gemini-2.5-flash
```

---

## Bagian 5 — Daftar cek setelah online

- [ ] Buka `APP_URL` → muncul halaman **Login**.
- [ ] Login `dosen@nyumpuk.test` / `password` berhasil.
- [ ] Buka `/tugas`, coba **seret kartu** antar kolom.
- [ ] Buka `/ai-advisor` → tekan **Buat rekomendasi** (jalan walau tanpa API key).
- [ ] Kalau ada error 500: pastikan `APP_KEY` terisi dan kredensial DB benar.

---

## Troubleshooting

| Gejala | Penyebab & solusi |
|--------|-------------------|
| Halaman lambat saat pertama dibuka | Host gratis "tidur". Buka sekali untuk membangunkan sebelum demo. |
| Error 500 setelah deploy | `APP_KEY` kosong, atau kredensial `DB_*` salah. Cek log host. |
| `could not find driver` | Ekstensi `pdo_pgsql` belum aktif di host. Aktifkan / pilih runtime PHP yang mendukung. |
| Data hilang / "relation does not exist" | Migrasi belum dijalankan ke Supabase → jalankan `php artisan migrate --seed --env=production`. |
| Supabase "paused" | Proyek gratis pause setelah 1 minggu idle → Restore dari dashboard Supabase. |

---

*Lihat juga `explanation.md` (penjelasan struktur kode) dan `planning.md` (latar belakang produk).*
