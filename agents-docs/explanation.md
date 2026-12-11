# Penjelasan Proyek Nyumpuk

Dokumen ini menjelaskan **seluruh proyek Nyumpuk** dengan bahasa yang mudah dipahami,
bahkan untuk pembaca yang belum pernah menulis kode. Isinya: gambaran produk, istilah
dasar, struktur folder, **kegunaan setiap file dan keterkaitannya**, alur kerja, dan
penjelasan konsep yang sulit (AI, realtime, drag & drop, dan lain-lain).

> Dibaca berurutan boleh, dijadikan kamus juga boleh. Kalau kamu diminta menjelaskan
> atau mendemokan proyek ini, lihat bagian **§10 Skenario Demo**.

---

## 1. Apa itu Nyumpuk?

Nyumpuk adalah aplikasi web untuk membantu **mahasiswa** mengelola tugas dan waktu
belajar, sekaligus membantu **dosen wali** memantau kondisi mahasiswa bimbingannya
**sebelum** masalah menjadi besar (bimbingan preventif, bukan reaktif).

Nyumpuk dibangun dengan **Laravel + Livewire** dan punya tiga peran pengguna:
Administrator, Dosen, dan Mahasiswa. Ada **12 fitur** (lihat §4), **3 peran**,
sebuah fitur **realtime** (data ter-update sendiri), dan **integrasi AI** (Google Gemini)
yang tetap berjalan walau tanpa internet (mode lokal).

---

## 2. Kamus istilah singkat

| Istilah | Arti sederhana |
|---------|----------------|
| **Laravel** | Kerangka kerja PHP untuk membuat web. Menyediakan pondasi: routing, database, autentikasi, dll. |
| **Livewire** | Paket Laravel yang membuat halaman **dinamis tanpa menulis banyak JavaScript**. Komponen ditulis di PHP; perubahan langsung dikirim ke browser. |
| **Komponen** | Potongan halaman yang mengurus dirinya sendiri (data + tampilan). Contoh: papan Kanban. |
| **Route** | "Pintu" halaman. Contoh: `/tugas` membuka papan Kanban. |
| **Controller** | Pengendali proses sederhana (mis. login). |
| **Model** | Perwakilan satu **tabel** database dalam bentuk kode (mis. `Task` = tabel `tasks`). |
| **Migration** | Resep untuk membuat/mengubah tabel database. |
| **Seeder** | Pengisi data contoh ke database. |
| **Middleware** | "Penjaga pintu" yang memeriksa izin sebelum halaman dibuka (mis. cek peran). |
| **Relasi** | Hubungan antar tabel (mis. satu mahasiswa punya banyak tugas). |
| **`wire:model`** | Menghubungkan input di layar dengan data di server (dua arah). |
| **`wire:poll`** | Menyuruh komponen **menyegarkan diri sendiri tiap beberapa detik** → efek realtime. |
| **Blade** | Bahasa template Laravel untuk menyusun HTML. File berekstensi `.blade.php`. |
| **Alpine.js** | Pustaka JavaScript kecil, dipakai di sini untuk **drag & drop** kartu Kanban. |

---

## 3. Cara menjalankan

```bash
composer install                 # pasang dependensi PHP
cp .env.example .env             # buat file konfigurasi (lewati bila sudah ada)
php artisan key:generate         # buat kunci aplikasi
php artisan migrate:fresh --seed # buat tabel + isi data contoh
php artisan serve                # jalankan di http://localhost:8000
```

Syarla: **MySQL** harus aktif dan sudah ada database bernama `nyumpuk`
(pengaturan ada di `.env`: `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

Akun demo (kata sandi semua: `password`):

| Peran | Email |
|-------|-------|
| Admin | `admin@nyumpuk.test` |
| Dosen | `dosen@nyumpuk.test`, `dosen2@nyumpuk.test` |
| Mahasiswa | `andi@nyumpuk.test` (berisiko tinggi), `bella@nyumpuk.test`, dst. |

> Catatan: proyek **tidak memakai Node/npm** dan **tidak perlu proses build**.
> Tampilan memakai satu file CSS manual: `public/css/app.css`. Cukup edit file itu
> lalu refresh browser. Satu-satunya koneksi internet saat dipakai adalah **Google Fonts**
> (untuk huruf) dan **Gemini API** (bila API key diisi); keduanya bila gagal akan jatuh
> ke tampilan/fitur cadangan.

---

## 4. Peran & fitur

Tiga peran dibatasi oleh middleware `role` (lihat §8.3):

- **Mahasiswa** — mengelola tugas & belajar, memakai AI, membaca pesan dosen.
- **Dosen** — memantau mahasiswa bimbingan, melihat detail, mengirim bimbingan.
- **Admin** — mengelola akun dan data master.

| # | Fitur | Peran | File komponen utama |
|---|-------|-------|---------------------|
| 1 | Registrasi & login | Publik | `AuthController` |
| 2 | Profil & ganti kata sandi | Semua | `Shared/ProfileForm` |
| 3 | Papan Kanban (CRUD, drag & drop, label kesulitan) | Mahasiswa | `Student/KanbanBoard` |
| 4 | Study Log (catatan belajar) | Mahasiswa | `Student/StudyLogbook` |
| 5 | Dashboard grafik + deteksi dini | Mahasiswa | `Student/Dashboard` |
| 6 | AI Study Advisor (Gemini + lokal) | Mahasiswa | `Student/AiAdvisor` + `AiAdvisorService` |
| 7 | Pesan bimbingan dosen (realtime) | Mahasiswa | `Student/MessageInbox` |
| 8 | Notifikasi lonceng (realtime) | Semua | `Shared/NotificationBell` |
| 9 | Pusat pemantauan bimbingan | Dosen | `Dosen/Monitoring` |
| 10 | Detail & riwayat mahasiswa | Dosen | `Dosen/StudentDetail` |
| 11 | Manajemen pengguna | Admin | `Admin/UserManager` |
| 12 | Manajemen data master | Admin | `Admin/MasterData` |

---

## 5. Struktur folder

```
nyumpuk/
├── app/                     ← "otak" aplikasi (kode PHP)
│   ├── Http/
│   │   ├── Controllers/     ← pengendali (login, dsb.)
│   │   └── Middleware/       ← penjaga akses (role)
│   ├── Livewire/            ← komponen halaman (Admin, Dosen, Student, Shared)
│   ├── Models/              ← perwakilan tabel database
│   ├── Providers/           ← penyiapan aplikasi saat mulai
│   └── Services/            ← logika "berat" (analitik, AI)
├── bootstrap/               ← penyalaan aplikasi & daftar middleware
├── config/                  ← pengaturan (database, gemini, dsb.)
├── database/
│   ├── factories/           ← pembuat data palsu (untuk pengujian)
│   ├── migrations/          ← resep pembuatan tabel
│   └── seeders/             ← pengisi data contoh
├── public/                  ← file yang dibuka browser langsung
│   ├── css/app.css          ← seluruh tampilan (CSS manual)
│   ├── nyumpuk-logo.svg     ← logo
│   └── index.php            ← pintu masuk semua permintaan
├── resources/views/         ← semua template HTML (Blade)
│   ├── auth/                ← halaman login & daftar
│   ├── components/          ← potongan tampilan yang dipakai ulang
│   ├── layouts/             ← kerangka halaman
│   └── livewire/            ← template tiap komponen Livewire
├── routes/web.php           ← daftar semua halaman (URL → komponen)
├── tests/                   ← pengujian otomatis
├── agents-docs/             ← dokumen (planning.md, explanation.md, design/)
└── .env                     ← konfigurasi rahasia (jangan dibagikan)
```

**Aturan sederhana keterkaitan folder:** `routes/web.php` menunjuk komponen di
`app/Livewire`, tiap komponen memakai `app/Models` dan/atau `app/Services`, lalu
merender template di `resources/views/livewire`. Tampilan diatur `public/css/app.css`.

---

## 6. Penjelasan tiap file

### 6.1 Routing & penyalaan aplikasi

| File | Kegunaan | Terhubung ke |
|------|----------|--------------|
| `routes/web.php` | Daftar semua URL dan siapa yang boleh membukanya. | Semua komponen Livewire, `AuthController`, middleware `role`. |
| `routes/console.php` | Perintah terminal kustom (saat ini kosong/kosongan bawaan). | — |
| `bootstrap/app.php` | Menyalakan aplikasi; **mendaftarkan alias middleware `role`** dan render JSON. | `app/Http/Middleware/EnsureRole.php` |
| `bootstrap/providers.php` | Daftar *provider* yang dimuat. | `app/Providers/AppServiceProvider.php` |
| `public/index.php` | Titik masuk: setiap akses web lewat sini. | Laravel |

### 6.2 Konfigurasi (folder `config/`)

| File | Kegunaan |
|------|----------|
| `config/app.php` | Nama aplikasi, zona waktu (`Asia/Jakarta`), bahasa (`id`). |
| `config/database.php` | Koneksi database (default MySQL). |
| `config/services.php` | Berisi bagian `gemini` → membaca `GEMINI_API_KEY` & `GEMINI_MODEL` dari `.env`. |
| `config/auth.php` | Aturan login (memakai tabel `users`). |
| `config/session.php`, `config/cache.php`, dll. | Pengaturan bawaan Laravel (sesi, cache, antrean). |

### 6.3 Model (`app/Models/`) — perwakilan tabel

| File | Mewakili tabel | Terhubung ke |
|------|----------------|--------------|
| `User.php` | `users` | Punya relasi ke `Task`, `StudyLog`, `Notification`, `AiRecommendation`, `GuidanceMessage`, dan `mentorships` (relasi dosen↔mahasiswa). Punya helper `isAdmin()`, `isMahasiswa()`, `homeRoute()`, `initials()`. |
| `ProgramStudy.php` | `program_studies` | `hasMany` ke `Course` (mata kuliah) & `User` (mahasiswa). |
| `Course.php` | `courses` | Milik `ProgramStudy`; punya banyak `Task` & `StudyLog`. |
| `Task.php` | `tasks` | Milik `User` & `Course`. Berisi konstanta status (`todo/in_progress/done`), scope `overdue()`, dan helper `isOverdue()`, `daysLate()`. |
| `StudyLog.php` | `study_logs` | Milik `User` & `Course`. |
| `AiRecommendation.php` | `ai_recommendations` | Milik `User`; kolom `priorities` & `tips` otomatis jadi array (JSON). |
| `GuidanceMessage.php` | `guidance_messages` | Milik `User` sebagai `dosen` dan `mahasiswa`. |
| `Notification.php` | `notifications` | Milik `User`; scope `unread()`. |
| `Concerns/HasDifficulty.php` | (bukan tabel) | *Trait* berisi daftar tingkat kesulitan (`mudah/sedang/sulit`) & label. Dipakai `Task` dan `StudyLog`. |

### 6.4 Services (`app/Services/`) — logika yang berat

| File | Kegunaan | Terhubung ke |
|------|----------|--------------|
| `StudentAnalytics.php` | Menghitung jam belajar, streak, ringkasan tugas, dan **level risiko (deteksi dini)** seorang mahasiswa. | Dipakai oleh `Student/Dashboard`, `Dosen/Monitoring`, `Dosen/StudentDetail`, dan `AiAdvisorService`. |
| `AiAdvisorService.php` | Membuat rekomendasi belajar: coba **Gemini**, jika gagal pakai **analisis lokal**. | Memakai `StudentAnalytics` & model `Task`/`User`. Dipakai oleh `Student/AiAdvisor`. |

### 6.5 HTTP: Controller & Middleware

| File | Kegunaan | Terhubung ke |
|------|----------|--------------|
| `Http/Controllers/AuthController.php` | Menangani tampil & proses **login, registrasi, logout**. | View `auth/login`, `auth/register`; model `User` & `ProgramStudy`. |
| `Http/Controllers/Controller.php` | Controller dasar (kosong). | — |
| `Http/Middleware/EnsureRole.php` | Memastikan sudah login, akun aktif, dan peran diizinkan. | Dipakai di `routes/web.php` (alias `role`). |

### 6.6 Komponen Livewire (`app/Livewire/`)

Tiap komponen punya pasangan tampilan di `resources/views/livewire/...` dengan nama sama.

**Shared (dipakai semua peran):**

| Komponen | Kegunaan |
|----------|----------|
| `Shared/ProfileForm.php` | Halaman "Profil Saya": ubah nama/email/HP & ganti kata sandi. |
| `Shared/NotificationBell.php` | Lonceng notifikasi di bilah atas. **Realtime** (`wire:poll.5s`). |
| `Shared/Toast.php` | Menampilkan pesan singkat ("Tugas disimpan") lalu hilang sendiri. |

**Mahasiswa:**

| Komponen | Kegunaan |
|----------|----------|
| `Student/Dashboard.php` | Beranda: kartu angka, peringatan dini, grafik tren & donat, tugas terdekat. **Realtime** (`wire:poll.5s`). |
| `Student/KanbanBoard.php` | Papan tugas: tambah/ubah/hapus, filter, dan **pindah kartu antar kolom** (drag & drop). |
| `Student/StudyLogbook.php` | Catatan belajar: tambah/ubah/hapus + ringkasan hari ini & 7 hari terakhir. |
| `Student/AiAdvisor.php` | Tombol "Buat rekomendasi" → memanggil `AiAdvisorService`, menyimpan & menampilkan hasil. |
| `Student/MessageInbox.php` | Kotak pesan bimbingan dari dosen. **Realtime** (`wire:poll.5s`). |

**Dosen:**

| Komponen | Kegunaan |
|----------|----------|
| `Dosen/Monitoring.php` | Daftar semua mahasiswa bimbingan + metrik & risiko; kirim pesan bimbingan. **Realtime** (`wire:poll.10s`). |
| `Dosen/StudentDetail.php` | Detail satu mahasiswa (tugas, riwayat belajar, grafik, risiko) untuk sesi bimbingan. **Realtime** (`wire:poll.15s`). |

**Admin:**

| Komponen | Kegunaan |
|----------|----------|
| `Admin/UserManager.php` | Buat akun dosen/admin, aktif/nonaktifkan, reset sandi, atur dosen wali. |
| `Admin/MasterData.php` | Kelola program studi & mata kuliah. |

### 6.7 Tampilan (`resources/views/`)

**Layout (kerangka):**

| File | Kegunaan |
|------|----------|
| `layouts/app.blade.php` | Kerangka halaman setelah login: **sidebar menu** (menyesuaikan peran), bilah atas (lonceng + profil), dan tempat isi `{{ $slot }}`. Livewire otomatis memakainya untuk semua halaman penuh. |
| `components/layouts/guest.blade.php` | Kerangka halaman tamu (login/daftar) dengan panel kiri ber-pesan sambutan. |

**Halaman auth:**

| File | Kegunaan |
|------|----------|
| `auth/login.blade.php` | Form login + kotak akun demo. Mengirim ke `AuthController@login`. |
| `auth/register.blade.php` | Form pendaftaran mahasiswa baru. |

**Komponen tampilan yang dipakai ulang (`resources/views/components/`):**

| File | Kegunaan |
|------|----------|
| `app-icon.blade.php` | Kumpulan ikon SVG. Dipakai `<x-app-icon name="bell" />`. |
| `stat-card.blade.php` | Kotak angka statistik (`<x-stat-card ... />`). |
| `badge.blade.php` | Label kecil berwarna. |
| `difficulty-badge.blade.php` | Badge khusus tingkat kesulitan. |
| `risk-badge.blade.php` | Badge khusus level risiko (Aman / Perlu dipantau / Risiko tinggi). |
| `empty-state.blade.php` | Tampilan saat data kosong. |
| `modal.blade.php` | Jendela dialog (dipakai form tambah/ubah). |
| `line-chart.blade.php` | Grafik garis SVG (tanpa JavaScript). |
| `donut-chart.blade.php` | Grafik cincin SVG (proporsi status). |

**Tampilan Livewire (`resources/views/livewire/`)** — satu file per komponen:
`shared/{toast,notification-bell,profile-form}.blade.php`,
`student/{dashboard,kanban-board,study-logbook,ai-advisor,message-inbox}.blade.php`,
`dosen/{monitoring,student-detail}.blade.php`,
`admin/{user-manager,master-data}.blade.php`.

### 6.8 Public & tampilan akhir

| File | Kegunaan |
|------|----------|
| `public/css/app.css` | **Seluruh** gaya tampilan (warna, kartu, tombol, kanban, grafik). Ditulis manual. |
| `public/nyumpuk-logo.svg` | Logo aplikasi. |
| `public/index.php` | Pintu masuk web. |

### 6.9 Database

| File/Folder | Kegunaan |
|-------------|----------|
| `database/migrations/*` | Resep tabel: `program_studies`, `courses`, `users`, `cache`, `jobs`, `mentorships`, `tasks`, `study_logs`, `ai_recommendations`, `guidance_messages`, `notifications`. |
| `database/seeders/NyumpukSeeder.php` | Mengisi data contoh (prodi, mata kuliah, akun, tugas, study log, pesan, notifikasi). |
| `database/seeders/DatabaseSeeder.php` | Memanggil `NyumpukSeeder`. |
| `database/factories/*` | Pembuat data palsu untuk pengujian (`UserFactory`, `TaskFactory`, dst.). |

### 6.10 Pengujian (`tests/`)

| File | Kegunaan |
|------|----------|
| `tests/TestCase.php` | Dasar semua test. |
| `tests/Unit/StudentAnalyticsTest.php` | Menguji perhitungan analitik. |
| `tests/Feature/AuthTest.php` | Login, registrasi, akun nonaktif. |
| `tests/Feature/RoleAccessTest.php` | Pembatasan akses per peran. |
| `tests/Feature/KanbanTest.php` | Buat/pindah tugas & keamanan data. |
| `tests/Feature/PageSmokeTest.php` | Memastikan semua halaman bisa dibuka. |

---

## 7. Alur kerja (bagaimana sesuatu terjadi)

### 7.1 Login
1. Buka `/login` → `AuthController@showLogin` menampilkan `auth/login.blade.php`.
2. Kirim form → `AuthController@login` memvalidasi, mengecek akun aktif, lalu `Auth::attempt`.
3. Sukses → arahkan ke `/home` yang meneruskan ke halaman sesuai peran (`homeRoute()`).

### 7.2 Menambah tugas & memindahkan kartu (drag & drop)
1. Di `/tugas`, tombol "Tugas baru" memanggil `openCreate()` → muncul `modal`.
2. Isi form (`wire:model="title"`, dll.) → "Simpan" memanggil `saveTask()` → data divalidasi & disimpan lewat model `Task`.
3. **Drag & drop:** kartu `<article>` bisa diseret; saat dijatuhkan di kolom lain, Alpine memanggil `$wire.moveTask(id, 'status')` → status & `completed_at` diperbarui di database.

### 7.3 Mencatat Study Log
`/study-log` → `openCreate()` atau `editLog()` → `saveLog()` menyimpan ke `study_logs`.
Dashboard lalu menghitung ulang tren belajar (efeknya terlihat karena polling).

### 7.4 Membuat rekomendasi AI
1. Tombol "Buat rekomendasi" → `AiAdvisor::generate()`.
2. `AiAdvisorService::suggest()` menyusun "bahan" dari tugas & study log.
3. Coba **Gemini**; jika tidak bisa → **analisis lokal**.
4. Hasil disimpan ke `ai_recommendations` lalu ditampilkan (ringkasan, prioritas, tips).

### 7.5 Dosen kirim pesan → mahasiswa menerima (realtime)
1. Di `/pemantauan`, dosen klik "Kirim pesan" → `openMessage()` → isi → `sendMessage()`.
2. Sistem menyimpan `guidance_messages` **dan** membuat `notification` untuk mahasiswa.
3. Karena lonceng & inbox mahasiswa memakai `wire:poll`, notifikasi/pesan **muncul sendiri** dalam beberapa detik.

### 7.6 Deteksi dini (early warning)
`StudentAnalytics::risk()` memeriksa: jumlah tugas terlambat, jam belajar minggu ini,
tren dibanding minggu lalu, dan tugas sulit yang mendekati tenggat. Hasilnya satu level
(`aman` / `sedang` / `tinggi`) beserta daftar alasan. Level ini muncul di dashboard
mahasiswa dan di halaman pemantauan dosen.

---

## 8. Konsep yang sulit (dijelaskan sederhana)

### 8.1 Apa itu Livewire dan bagaimana ia bekerja?
Di web biasa, mengubah halaman butuh *refresh*. Livewire membuat halaman bisa berubah
**tanpa refresh**, tetapi ditulis di **PHP** (bukan JavaScript). Alurnya:

1. Komponen dirender pertama kali di server → HTML dikirim ke browser.
2. Saat kamu mengetik/klik, Livewire mengirim perubahan kecil ke server lewat AJAX.
3. Server menjalankan method PHP (mis. `saveTask()`) dan mengembalikan HTML baru.
4. Livewire menyisipkan HTML baru itu ke halaman (tanpa memuat ulang).

Ini sebabnya komponenmu punya **properti** (data, mis. `$title`) dan **method** (aksi,
mis. `saveTask()`), lalu tampilan `.blade.php` menghubungkannya dengan `wire:model` /
`wire:click`.

### 8.2 "Realtime" tanpa server khusus
Di proyek ini "realtime" dilakukan dengan **`wire:poll`**. Contoh:
`<div wire:poll.5s>` artinya komponen **menyegarkan dirinya setiap 5 detik**.
Jadi kalau dosen mengirim pesan, halaman mahasiswa ikut berubah sendiri.

> Kenapa tidak pakai WebSocket? WebSocket butuh menjalankan **server tambahan**
> (`php artisan reverb:start`). Agar proyek mudah dijalankan (cukup `php artisan serve`),
> dipakai polling yang jauh lebih sederhana, dengan hasil yang cukup realtime.

### 8.3 Membatasi akses per peran (`EnsureRole`)
`EnsureRole` adalah penjaga pintu. Di route ditulis `->middleware(['auth', 'role:dosen'])`.
Saat halaman dibuka, penjaga memeriksa: (1) sudah login? (2) akun aktif? (3) peran cocok?
Kalau tidak, akses ditolak. Ini yang membuat mahasiswa tak bisa membuka halaman admin.

### 8.4 Route model binding (mengambil data dari URL)
Route `/pemantauan/{user}` diisi otomatis dengan objek `User` yang cocok dengan angka di
URL. Contoh: `/pemantauan/5` → Laravel mengambil user id 5 lalu mengirimnya ke
`StudentDetail::mount(User $user)`. Di dalamnya, dosen **hanya** boleh melihat mahasiswa
bimbingannya (kalau bukan, hasilnya 404).

### 8.5 Relasi antar tabel
- **Satu ke banyak:** satu mahasiswa punya banyak tugas → `User hasMany Task`.
- **Banyak ke banyak:** satu dosen membimbing banyak mahasiswa, dan sebaliknya →
  lewat tabel perantara `mentorships` (`belongsToMany`). Inilah fitur "dosen wali".

### 8.6 Casts (mengubah tipe data otomatis)
Di model, `casts()` mengatur konversi otomatis:
- `'password' => 'hashed'` → kata sandi otomatis di-hash (aman, tidak tersimpan apa adanya).
- `'priorities' => 'array'` → teks JSON di database otomatis jadi array PHP.
- `'due_date' => 'date'` → jadi objek tanggal (bisa `->translatedFormat('d M')`).

### 8.7 Drag & drop Kanban (Alpine.js)
`x-data="{ dragging: null }"` menyimpan id kartu yang sedang diseret.
Kartu: `draggable="true"` dan `@dragstart="dragging = {id}"`.
Kolom: `@drop.prevent="if (dragging) { $wire.moveTask(dragging, 'todo') }"`.
Jadi saat kartu dijatuhkan, kita memanggil method Livewire `moveTask()`.

### 8.8 Memanggil AI & fallback lokal
`AiAdvisorService` mengirim data ke Gemini dan meminta **JSON** (`summary`, `priorities`,
`tips`). Bila: API key kosong / tidak ada internet / jawaban tidak valid → dipakai
**analisis lokal** (menghitung sendiri dari tugas & study log). Jadi fitur tidak pernah
"mati". Semua ini dibungkus `try/catch` supaya tidak menimbulkan error ke pengguna.

### 8.9 Grafik tanpa JavaScript
Grafik dibuat dari **SVG** di Blade:
- **Garis** (`line-chart`): menghitung koordinat tiap titik dari data jam belajar lalu menggambar `path`.
- **Cincin** (`donut-chart`): menggambar beberapa potongan lingkaran memakai `stroke-dasharray`.
Karena semua dihitung di server, tidak perlu pustaka grafik dan tetap ringan.

---

## 9. Kalau perlu contoh kode yang mudah dibaca

Contoh method Livewire paling sederhana (di `Student/KanbanBoard.php`):

```php
// Properti = data yang dipegang komponen. wire:model menghubungkannya ke input.
public string $title = '';

// Method = aksi yang bisa dipanggil dari tombol (wire:click / wire:submit).
public function saveTask(): void
{
    $validated = $this->validate();          // periksa isi form
    auth()->user()->tasks()->create([...]);  // simpan ke database
    $this->closeModal();                      // tutup modal
    $this->dispatch('notify', message: 'Tugas ditambahkan.', type: 'success');
}
```

`$this->dispatch('notify', ...)` mengirim pesan ke komponen `Toast`, yang menampilkannya
lalu menyembunyikannya sendiri setelah 3,5 detik.

---

## 10. Skenario demo (bahan kalau diminta presentasi)

**Mahasiswa (login `andi@nyumpuk.test` / `password`):**
1. Beranda menampilkan **peringatan dini** (merah) + grafik tren & donat.
2. Buka **Papan Tugas** → seret kartu dari "Belum" ke "Dikerjakan", lalu ke "Selesai".
3. Buka **Study Log** → tambah catatan → balik ke Beranda, angka ikut berubah.
4. Buka **AI Advisor** → tekan "Buat rekomendasi" → muncul prioritas & tips.
5. Buka **Pesan Dosen** → lihat pesan dari dosen.

**Dosen (login `dosen@nyumpuk.test`):**
1. **Pemantauan**: lihat rata-rata jam belajar, jumlah risiko tinggi, daftar mahasiswa.
2. Klik **Detail** mahasiswa `Andi` → lihat tugas terlambat & riwayat belajar.
3. Klik **Kirim pesan** → kirim bimbingan.

**Realtime:** biarkan dua jendela terbuka (dosen & mahasiswa). Kirim pesan dari dosen;
tanpa refresh, lonceng & inbox mahasiswa berubah dalam ±5 detik.

**Admin (login `admin@nyumpuk.test`):** kelola pengguna & data master.

---

## 11. Cara mengubah hal-hal umum

| Ingin… | Lakukan |
|--------|---------|
| **Ganti warna** | Ubah variabel di bagian atas `public/css/app.css` (`--primary`, `--accent`, dll.). Tak perlu build. |
| **Isi API key Gemini** | Isi `GEMINI_API_KEY=...` di `.env`, lalu `php artisan config:clear`. AI langsung memakai Gemini. |
| **Ubah target jam belajar minggu** | Ubah `WEEKLY_TARGET_HOURS` di `app/Services/StudentAnalytics.php`. |
| **Tambah mata kuliah/prodi** | Lewat menu **Data Master** (admin) — tak perlu kode. |
| **Tambah mahasiswa/dosen** | Mahasiswa daftar sendiri; dosen/admin dibuat lewat **Kelola Pengguna**. |
| **Tambah jenis kesulitan** | Ubah `App\Models\Concerns\HasDifficulty` (daftar `DIFFICULTIES` + label). |
| **Ubah data contoh** | Edit `database/seeders/NyumpukSeeder.php`, lalu `php artisan migrate:fresh --seed`. |

---

## 12. Perintah penting

```bash
php artisan serve                 # jalankan aplikasi
php artisan migrate:fresh --seed  # reset database + isi data contoh
php artisan test --compact        # jalankan pengujian
vendor/bin/pint                   # rapikan format kode PHP
php artisan optimize:clear        # bersihkan cache (config/route/view)
```

---

*Dokumen ini bagian dari folder `agents-docs/`. Lihat juga `planning.md` (latar belakang
produk) dan `design/general-ui.jpg` (acuan tampilan).*
