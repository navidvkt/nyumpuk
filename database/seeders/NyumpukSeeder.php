<?php

namespace Database\Seeders;

use App\Models\AiRecommendation;
use App\Models\Course;
use App\Models\GuidanceMessage;
use App\Models\Notification;
use App\Models\ProgramStudy;
use App\Models\StudyLog;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * NyumpukSeeder = mengisi database dengan data contoh supaya aplikasi
 * langsung bisa dicoba setelah "php artisan migrate --seed".
 *
 * Semua akun memakai kata sandi: "password".
 */
class NyumpukSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Program studi --------------------------------------------------
        $informatika = ProgramStudy::create([
            'code' => 'IF',
            'name' => 'Teknik Informatika',
            'description' => 'Rekayasa perangkat lunak dan sistem komputer.',
        ]);
        $sistemInformasi = ProgramStudy::create([
            'code' => 'SI',
            'name' => 'Sistem Informasi',
            'description' => 'Analisis sistem dan manajemen informasi.',
        ]);

        // 2) Mata kuliah ----------------------------------------------------
        $courseNames = [
            ['IF101', 'Algoritma & Struktur Data', 4, $informatika->id],
            ['IF102', 'Basis Data', 3, $informatika->id],
            ['IF103', 'Jaringan Komputer', 3, $informatika->id],
            ['SI101', 'Analisis Sistem', 3, $sistemInformasi->id],
            ['SI102', 'Manajemen Proyek', 2, $sistemInformasi->id],
            ['MKU01', 'Kewirausahaan', 2, null],
        ];
        foreach ($courseNames as [$code, $name, $credits, $programId]) {
            Course::create([
                'code' => $code,
                'name' => $name,
                'credits' => $credits,
                'program_study_id' => $programId,
            ]);
        }

        // 3) Akun: admin & dosen -------------------------------------------
        User::create([
            'name' => 'Administrator Nyumpuk',
            'email' => 'admin@nyumpuk.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $dosen = User::create([
            'name' => 'Dr. Rina Wulandari',
            'email' => 'dosen@nyumpuk.test',
            'password' => 'password',
            'role' => User::ROLE_DOSEN,
        ]);
        $dosen2 = User::create([
            'name' => 'Bagus Pratama, M.Kom',
            'email' => 'dosen2@nyumpuk.test',
            'password' => 'password',
            'role' => User::ROLE_DOSEN,
        ]);

        // 4) Akun mahasiswa + penugasan dosen wali -------------------------
        $students = [
            ['Andi Saputra', '20230001', 'andi@nyumpuk.test', $informatika->id, true],
            ['Bella Putri', '20230002', 'bella@nyumpuk.test', $informatika->id, false],
            ['Chandra Adi', '20230003', 'chandra@nyumpuk.test', $informatika->id, false],
            ['Dewi Lestari', '20230004', 'dewi@nyumpuk.test', $sistemInformasi->id, false],
            ['Eko Prasetyo', '20230005', 'eko@nyumpuk.test', $sistemInformasi->id, true],
            ['Farah Nabila', '20230006', 'farah@nyumpuk.test', $sistemInformasi->id, false],
        ];

        foreach ($students as [$name, $nim, $email, $programId, $risk]) {
            $student = User::create([
                'name' => $name,
                'nim' => $nim,
                'email' => $email,
                'password' => 'password',
                'role' => User::ROLE_MAHASISWA,
                'program_study_id' => $programId,
            ]);

            // Tentukan dosen wali. Eko dibimbing dua dosen (contoh relasi banyak).
            $student->mentors()->attach(
                $nim === '20230005' ? [$dosen->id, $dosen2->id] : [$dosen->id]
            );

            $this->seedTasks($student, $risk);
            $this->seedStudyLogs($student, $risk);
        }

        // 5) Contoh data pelengkap untuk mahasiswa "berisiko" (Andi) --------
        $andi = User::where('email', 'andi@nyumpuk.test')->first();

        AiRecommendation::create([
            'user_id' => $andi->id,
            'summary' => 'Beberapa tugas sudah terlambat dan jam belajar menurun. '
                .'Fokus selesaikan tugas Basis Data lebih dulu.',
            'priorities' => [
                'Basis Data: query kompleks (sulit)',
                'Algoritma: dynamic programming',
                'Jaringan: subnetting',
            ],
            'tips' => [
                'Mulai dengan sesi 45 menit untuk tugas paling mendesak.',
                'Catat progres harian agar dosen bisa memantau.',
            ],
            'source' => 'lokal',
        ]);

        GuidanceMessage::create([
            'dosen_id' => $dosen->id,
            'mahasiswa_id' => $andi->id,
            'subject' => 'Yuk, atur ulang jadwal belajarmu',
            'body' => 'Saya lihat beberapa tugas mulai terlambat dan jam belajarmu menurun. '
                .'Apakah ada kesulitan yang sedang kamu hadapi? Kita bisa susun ulang prioritas sebelum UTS.',
        ]);

        Notification::create([
            'user_id' => $andi->id,
            'type' => 'warning',
            'title' => 'Peringatan dini: konsistensi belajar menurun',
            'body' => 'Jam belajar minggu ini rendah dan ada tugas yang lewat tenggat. Buka AI Advisor untuk prioritas.',
            'link' => route('student.ai'),
        ]);

        Notification::create([
            'user_id' => $dosen->id,
            'type' => 'warning',
            'title' => 'Andi Saputra masuk kategori risiko tinggi',
            'body' => 'Tugas terlambat dan jam belajar menurun. Pertimbangkan menghubungi sebelum UTS.',
            'link' => route('dosen.student', $andi),
        ]);
    }

    /** Buat contoh tugas untuk seorang mahasiswa. */
    private function seedTasks(User $student, bool $risk): void
    {
        // [nama mata kuliah, judul tugas, kesulitan, status, selisih hari dari hari ini]
        $definitions = $risk
            ? [
                ['Algoritma & Struktur Data', 'Tugas Dynamic Programming', 'sulit', Task::STATUS_TODO, -5],
                ['Basis Data', 'Query JOIN & Agregasi', 'sulit', Task::STATUS_TODO, -3],
                ['Jaringan Komputer', 'Konfigurasi Routing', 'sedang', Task::STATUS_TODO, -1],
                ['Kewirausahaan', 'Proposal Usaha', 'mudah', Task::STATUS_IN_PROGRESS, 2],
                ['Algoritma & Struktur Data', 'Latihan Rekursi', 'sedang', Task::STATUS_DONE, 4],
            ]
            : [
                ['Algoritma & Struktur Data', 'Latihan Sorting', 'sedang', Task::STATUS_DONE, 2],
                ['Basis Data', 'Normalisasi Tabel', 'mudah', Task::STATUS_DONE, 3],
                ['Jaringan Komputer', 'Subnetting', 'sedang', Task::STATUS_IN_PROGRESS, 4],
                ['Analisis Sistem', 'Diagram Use Case', 'mudah', Task::STATUS_TODO, 6],
                ['Manajemen Proyek', 'Gantt Chart', 'sedang', Task::STATUS_TODO, 9],
            ];

        foreach ($definitions as $position => [$courseName, $title, $difficulty, $status, $dueOffset]) {
            Task::create([
                'user_id' => $student->id,
                'course_id' => Course::where('name', $courseName)->value('id'),
                'title' => $title,
                'description' => 'Dibuat melalui papan Kanban Nyumpuk.',
                'difficulty' => $difficulty,
                'status' => $status,
                'due_date' => now()->addDays($dueOffset)->toDateString(),
                'completed_at' => $status === Task::STATUS_DONE ? now()->subDay() : null,
                'position' => $position,
            ]);
        }
    }

    /** Buat contoh catatan belajar selama 8 minggu terakhir. */
    private function seedStudyLogs(User $student, bool $risk): void
    {
        for ($week = 7; $week >= 0; $week--) {
            // Mahasiswa berisiko: jam belajar menurun tajam beberapa minggu terakhir.
            $minutes = $risk
                ? match (true) {
                    $week >= 5 => 240,
                    $week >= 3 => 90,
                    default => 25,
                }
            : 200 + ($week % 3) * 20;

            $sessions = $risk && $week < 2 ? 1 : 3;

            for ($day = 0; $day < $sessions; $day++) {
                $date = now()->subWeeks($week)->startOfWeek()->addDays($day * 2 + 1);
                if ($date->isFuture()) {
                    continue; // jangan membuat catatan di masa depan
                }

                StudyLog::create([
                    'user_id' => $student->id,
                    'course_id' => Course::inRandomOrder()->value('id'),
                    'topic' => collect(['Algoritma', 'Basis Data', 'Jaringan', 'Analisis Sistem', 'Manajemen Proyek'])->random(),
                    'minutes' => max(10, $minutes + random_int(-15, 15)),
                    'difficulty' => collect(['mudah', 'sedang', 'sulit'])->random(),
                    'studied_at' => $date->toDateString(),
                    'notes' => 'Sesi belajar mandiri.',
                ]);
            }
        }
    }
}
