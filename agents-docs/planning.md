## Problem Statement

- Mahasiswa
1. Manajemen Waktu Belajar yang Tidak Teratur: Mahasiswa kesulitan menentukan kapan harus belajar, berapa lama durasi optimal, dan materi mana yang prioritas akibat padatnya kegiatan kampus atau pekerjaan.

2. Persebaran Tugas dan Tenggat Waktu: Info tugas, jadwal pengumpulan, dan kegiatan kampus sering tersebar di berbagai platform (tidak ada pusat).

3. Deteksi Penurunan Performa yang Terlambat: Mahasiswa baru menyadari penurunan performa belajar saat nilai buruk keluar atau ujian sudah dekat karena ketiadaan pencatatan dan evaluasi kebiasaan belajar secara rutin.

4. Tidak Ada Evaluasi & Rekomendasi Belajar: Mahasiswa tidak memiliki alat yang memberikan saran perbaikan konkret (actionable feedback) ketika konsistensi belajar mereka mulai menurun.

- Dosen/Wali
1. Keterbatasan Waktu Pembimbing: Jumlah mahasiswa yang banyak membuat dosen tidak memiliki waktu untuk memantau belajar masing-masing mahasiswa secara rutin.

2. Keterbatasan Visibilitas Belajar Mahasiswa: Dosen hanya tahu terhadap hasil akhir (nilai ujian/tugas), sementara dinamika harian, seperti manajemen waktu, beban tugas yang menumpuk, atau kesulitan memahami materi, tidak terdeteksi secara langsung.

3. Pola Bimbingan Bersifat Reaktif, Bukan Preventif: Intervensi atau arahan sering kali terlambat karena masalah baru teridentifikasi setelah nilai anjlok atau saat krisis akademik terjadi di akhir semester.

4. Tidak Adanya Rekam Jejak Belajar (Study Log): Sesi bimbingan akademik sering berjalan kurang efektif karena minimnya data kebiasaan belajar mahasiswa yang valid untuk dijadikan evaluasi.

#### Maksud dari prevetif dalam sistem
```
Misalnya ada mahasiswa bernama Andi.

Kondisi yang terjadi:

Minggu 1–3 → Andi mulai jarang belajar dan beberapa tugas mulai terlambat.

Minggu 4–6 → Tugas semakin menumpuk dan Andi mulai kesulitan mengikuti materi kuliah.

Minggu 7 → Andi mendapat nilai kuis yang rendah.

Minggu 8 → UTS dilakukan dan nilai Andi sangat rendah.

Setelah melihat nilai UTS, dosen baru mengetahui bahwa Andi mengalami kesulitan belajar.

Dosen kemudian mengajak Andi berdiskusi dan memberikan saran.

Ini disebut bimbingan reaktif, karena dosen memberikan bantuan setelah masalah sudah terjadi.

Bagaimana kalau dilakukan secara preventif?
Misalnya sistem dapat melihat bahwa:

Andi mulai sering melewatkan jadwal belajar.

Beberapa tugas belum dikerjakan.

Tugas sering dikumpulkan mendekati atau melewati tenggat waktu.

Waktu belajar Andi semakin berkurang.

Nilai kuis mulai mengalami penurunan.

Kemudian sistem memberikan peringatan atau informasi kepada mahasiswa dan dosen pembimbing.

Dosen dapat menghubungi Andi sebelum UTS:

"Saya melihat beberapa tugas kamu mulai terlambat dan nilai kuis juga mengalami penurunan. Apakah ada kesulitan yang sedang kamu hadapi?"

Dosen kemudian bisa membantu Andi mengatur kembali jadwal belajar, memahami materi yang sulit, atau mencari solusi terhadap masalah yang dihadapi
```

---
## Solutions

- Mahasiswa
1. Papan Kanban (Task Management)
Mahasiswa mengelola tugas kuliah dengan visual papan kolom (misal: To-Do, In Progress, Done). Bebas menambah tugas baru, menghapus tugas, edit deadline, dan memindahkan kartu tugas antar-kolom dengan mudah (drag and drop). Visual Kanban menghilangkan rasa pusing, karena mahasiswa langsung tahu tugas apa yang sedang berjalan dan mana yang sudah tuntas.

2. Pencatat Waktu & Evaluasi Belajar (Study Log)
Tempat pencatatan durasi belajar harian dan topik materi yang dipelajari. untuk sarana evaluasi mandiri agar waktu belajar terukur dan topik sulit diketahui.

3. Dashboard Visualisasi (Interactive Charts)
Mengubah catatan Study Log dan status tugas menjadi grafik visual.  Membantu mahasiswa sadar lebih awal jika jam belajarnya turun drastis sebelum nilai ujian keluar.

4. AI Study Advisor
AI menganalisis data log belajar dan beban tugas di papan Kanban secara otomatis. Memberikan masukan personal berupa mata kuliah atau materi mana yang harus diprioritaskan minggu ini dan tips manajemen waktu yang realistis.

- Dosen/Wali
1. Pusat Pemantauan Mahasiswa (Monitoring Dashboard)
Dosen dapat melihat rekap data seluruh mahasiswa bimbingan dalam satu tampilan tanpa perlu bertanya manual satu per satu. Dosen dapat melihat grafik asli kelas, seperti rata-rata jam belajar mandiri dan rasio penyelesaian tugas seluruh mahasiswa.

2. Sistem Deteksi Dini (Early Warning)
Dosen bisa mengetahui mahasiswa yang memiliki jam belajar sangat rendah atau memiliki tugas menumpuk di kolom To-Do yang melewati deadline. Memungkinkan dosen melakukan tindakan bimbingan secara cepat dan proaktif sebelum mahasiswa mengalami kegagalan akademik di akhir semester.

3. Bimbingan Berbasis Bukti Nyata
Saat sesi konsultasi, dosen memiliki bahan rujukan, seperti riwayat belajar mahasiswa berdasarkan Study Log dan histori Kanban, jadinya bimbingan tepat sasaran dan solutif.

--- 
## The Product

Nyumpuk adalah platform manajemen akademik cerdas berbasis Laravel + Livewire yang menghubungkan mahasiswa dan dosen/wali dalam satu ekosistem (tempat) untuk mencegah tugas kuliah menumpuk, mengatur prioritas belajar dan mengatasi keterlambatan bimbingan akademik.

#### How It Works?
Cara kerja sistem ini menggabungkan peran mahasiswa, dosen, dan AI secara saling terhubung:

- Papan Kanban Berbasis Tingkat Kesulitan:
Mahasiswa mengelola alur pengerjaan tugas secara fleksibel (To-Do, In Progress, Done) sekaligus mencantumkan label tingkat kesulitan (Mudah, Sedang, Sulit) pada tiap tugas. Jika ada tugas yang melewati tenggat waktu (overdue), dosen dapat langsung melihat statusnya dan tingkat kesulitannya dari dashboard pengawas. Hal ini membantu dosen membedakan apakah keterlambatan terjadi murni akibat materi yang sangat rumit atau kendala kedisiplinan belajar.

- Pencatatan Belajar (Study Log) & Sinkronisasi Visual:
Mahasiswa mencatat durasi belajar harian dan kendala materi yang dihadapi melalui Study Log. Data ini langsung diolah menjadi grafik visual di dashboard: mahasiswa dapat mengevaluasi konsistensi belajarnya sendiri, sementara dosen memperoleh data riwayat belajar yang nyata (evidence-based) untuk bahan bimbingan perwalian, bukan sekadar menduga-duga dari nilai akhir.

- Asisten AI sebagai Penyeimbang Beban & Pengambil Keputusan:
AI akan membaca beban tugas di Kanban (terutama yang berlabel Sulit dan mendekati deadline) serta riwayat jam belajar di Study Log. AI otomatis memberikan prioritas materi yang harus dipelajari mahasiswa lebih dulu agar tugas tidak semakin menumpuk. Di sisi lain, ringkasan beban ini membantu dosen memetakan mahasiswa mana yang berisiko tinggi (burnout atau gagal mata kuliah) sehingga pendampingan dosen bisa dilakukan lebih cepat sebelum masa ujian tiba.

---
## Target User

Ada dua kelompok yang bisa menggunakan program ini, yaitu:
#### Core Users

1. Mahasiswa
- Mahasiswa memiliki beban tugas banyak dari berbagai mata kuliah.
- Mahasiswa yang _freelance/part-time_ atau aktif organisasi butuh manajemen waktu belajar mandiri yang ketat.
- Mahasiswa yang butuh panduan AI untuk memprioritaskan materi berdasarkan tingkat kesulitan tugas dan materi.

2. Dosen/Wali
- Dosen/wali bertanggung jawab memantau kondisi dan progres studi mahasiswa yang dibimbingnya.
- Dosen/wali yang ingin mengevaluasi apakah tugas yang diberikan dinilai terlalu sulit atau beban belajarnya terlalu padat bagi mahasiswa.
- Dosen/wali yang ingin mengetahui matkul yang sulit dipahami banyak mahasiswa.
- Dosen/wali yang tidak memiliki waktu luang untuk rutin memantau progres studi mahasiswanya.
#### Secondary Users

1. Siswa dan guru sekolah
- Siswa yang mempersiapkan ujian akhir atau seleksi masuk perguruan tinggi **negeri** dengan banyak latihan soal dan tugas sekolah.
- Guru BK atau wali kelas yang perlu memantau ketuntasan tugas siswa secara preventif.

2. Peserta Bootcamp dan mentor
- Peserta program pelatihan (_coding bootcamp_, data science, dll.) yang memiliki _project deadline_ ketat dan materi belajar yang padat.
- Mentor bootcamp membutuhkan visibilitas terhadap seberapa lama peserta mempraktikkan materi dan tugas modul mana yang paling sering membuat peserta macet (_stuck_).

---
## Role Users

1. **Administrator:** Penanggung jawab teknis, pemeliharaan sistem, dan master data.
2. **Dosen/Pengawas:** Pembimbing akademik yang memantau performa, riwayat tugas, dan kendala belajar mahasiswa.
3. **Mahasiswa:** Pengguna aktif yang mengelola papan Kanban tugas, mencatat Study Log, dan menerima saran prioritas belajar dari AI.

---
### Permission Access

| **Modul / Fitur**                                 | **Mahasiswa** | **Dosen**        | **Admin** | **Keterangan & Batasan Akses**                                                                                                   |
| ------------------------------------------------- | ------------- | ---------------- | --------- | -------------------------------------------------------------------------------------------------------------------------------- |
| **Registrasi Akun Baru**                          | ✅ _(Publik)_  | ❌                | ❌         | Mahasiswa mendaftar mandiri; akun Dosen & Admin dibuatkan oleh Admin untuk keamanan.                                             |
| **Login & Kelola Profil**                         | ✅             | ✅                | ✅         | Setiap role login dengan autentikasi email & password serta dapat mengubah profil/password masing-masing.                        |
| **Papan Kanban Tugas (CRUD + Label Kesulitan)**   | ✅ _(Pribadi)_ | ❌ _(Hanya Baca)_ | ❌         | Mahasiswa menambah, mengedit, menghapus tugas, dan mengatur tingkat kesulitan (_Mudah, Sedang, Sulit_).                          |
| **Pencatatan Belajar / Study Log (CRUD)**         | ✅ _(Pribadi)_ | ❌                | ❌         | Mahasiswa mencatat durasi belajar harian dan topik materi yang dipelajari.                                                       |
| **Rekomendasi Belajar AI (AI Advisor)**           | ✅             | ❌                | ❌         | Mahasiswa meminta AI merumuskan prioritas materi berdasarkan tugas di Kanban dan data Study Log.                                 |
| **Dashboard Grafik Pribadi (Charts)**             | ✅             | ❌                | ❌         | Visualisasi status tugas dan tren jam belajar mandiri mingguan (donut chart)                                                     |
| **Dashboard Pengawasan & Agregat (Charts)**       | ❌             | ✅                | ❌         | Dosen melihat grafik rata-rata jam belajar kelas, rasio tugas selesai, serta rekap tugas _overdue_ beserta tingkat kesulitannya. |
| **Detail Riwayat Mahasiswa Bimbingan**            | ❌             | ✅                | ❌         | Dosen dapat melihat data historis Study Log dan kartu tugas mahasiswa tertentu saat sesi bimbingan/perwalian.                    |
| **Manajemen Pengguna (User Management)**          | ❌             | ❌                | ✅         | Admin dapat melihat seluruh daftar user, membuat akun Dosen, menonaktifkan akun yang melanggar, atau reset password.             |
| **Manajemen Data Master (Mata Kuliah / Jurusan)** | ❌             | ❌                | ✅         | Admin mengelola data master program studi dan daftar mata kuliah agar penamaan data konsisten di sistem.                         |