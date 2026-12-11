<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * StudentAnalytics = otak yang mengubah data mentah (tugas & study log)
 * menjadi angka-angka bermakna: jam belajar, streak, ringkasan tugas,
 * dan status risiko (deteksi dini).
 *
 * Dipakai bersama oleh:
 *  - Dashboard mahasiswa        (Student\Dashboard)
 *  - Pemantauan dosen           (Dosen\Monitoring)
 *  - Detail mahasiswa           (Dosen\StudentDetail)
 *  - Penasihat AI               (AiAdvisorService)
 *
 * Karena logikanya di satu tempat, angka di semua halaman pasti konsisten.
 */
class StudentAnalytics
{
    /** Target jam belajar per minggu, dipakai untuk menilai konsistensi. */
    public const WEEKLY_TARGET_HOURS = 7;

    /**
     * Jendela 7 hari "berjalan": mulai 6 hari lalu s/d hari ini.
     * Kita pakai jendela berjalan (rolling), bukan minggu kalender,
     * supaya angkanya tidak melompat drastis tiap hari Senin.
     */
    private function weekStart(): Carbon
    {
        return now()->subDays(6)->startOfDay();
    }

    /** Total menit belajar dalam 7 hari terakhir. */
    public function weeklyMinutes(User $student): int
    {
        return (int) $student->studyLogs()
            ->studiedBetween($this->weekStart(), now()->endOfDay())
            ->sum('minutes');
    }

    /** Total menit belajar pada 7 hari sebelumnya (untuk melihat tren). */
    public function previousWeeklyMinutes(User $student): int
    {
        $start = $this->weekStart()->copy()->subDays(7);
        $end = $this->weekStart()->copy()->subSecond();

        return (int) $student->studyLogs()
            ->studiedBetween($start, $end)
            ->sum('minutes');
    }

    /**
     * Jam belajar per hari untuk N hari terakhir.
     * Hasil: [['label' => 'Sen', 'hours' => 1.5], ...] — dipakai untuk grafik garis.
     */
    public function dailyHours(User $student, int $days = 7): array
    {
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        // Ambil total menit per tanggal (dikelompokkan).
        $totals = $student->studyLogs()
            ->selectRaw('studied_at, SUM(minutes) as total')
            ->groupBy('studied_at')
            ->pluck('total', 'studied_at');

        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->toDateString();
            $series[] = [
                'label' => $dayNames[$date->dayOfWeek],
                'hours' => round(((int) ($totals[$key] ?? 0)) / 60, 1),
            ];
        }

        return $series;
    }

    /**
     * Streak = berapa hari berturut-turut mahasiswa mencatat belajar.
     * Hari ini boleh belum ada catatan (tidak langsung memutus streak).
     */
    public function streak(User $student): int
    {
        $dateStrings = $student->studyLogs()
            ->where('studied_at', '>=', now()->subDays(60)->toDateString())
            ->get(['studied_at'])
            ->map(fn ($log) => $log->studied_at->toDateString())
            ->unique()
            ->all();

        $present = array_flip($dateStrings);
        $streak = 0;

        for ($i = 0; $i < 60; $i++) {
            $key = now()->subDays($i)->toDateString();

            if (isset($present[$key])) {
                $streak++;
            } elseif ($i === 0) {
                continue; // hari ini belum belajar: jangan putus streak
            } else {
                break;
            }
        }

        return $streak;
    }

    /**
     * Ringkasan tugas: jumlah per status + berapa yang terlambat.
     *
     * @return array{total:int, todo:int, in_progress:int, done:int, overdue:int}
     */
    public function taskSummary(User $student): array
    {
        $counts = $student->tasks()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'total' => (int) $counts->sum(),
            'todo' => (int) ($counts[Task::STATUS_TODO] ?? 0),
            'in_progress' => (int) ($counts[Task::STATUS_IN_PROGRESS] ?? 0),
            'done' => (int) ($counts[Task::STATUS_DONE] ?? 0),
            'overdue' => $student->tasks()->overdue()->count(),
        ];
    }

    /**
     * Deteksi dini (early warning): tentukan level risiko seorang mahasiswa
     * berdasarkan keterlambatan tugas dan kebiasaan belajar.
     *
     * @return array{level:string, reasons:array<int,string>, weekly_minutes:int, previous_week_minutes:int}
     */
    public function risk(User $student): array
    {
        $summary = $this->taskSummary($student);
        $weekly = $this->weeklyMinutes($student);
        $previous = $this->previousWeeklyMinutes($student);
        $targetMinutes = self::WEEKLY_TARGET_HOURS * 60;
        $lowStudy = $weekly < $targetMinutes * 0.5;

        $reasons = [];

        if ($summary['overdue'] >= 2) {
            $reasons[] = $summary['overdue'].' tugas sudah melewati tenggat waktu.';
        } elseif ($summary['overdue'] === 1) {
            $reasons[] = 'Ada 1 tugas yang melewati tenggat waktu.';
        }

        if ($lowStudy) {
            $reasons[] = 'Jam belajar minggu ini rendah: '.round($weekly / 60, 1)
                .' jam dari target '.self::WEEKLY_TARGET_HOURS.' jam.';
        } elseif ($previous > 0 && $weekly < $previous * 0.6) {
            $reasons[] = 'Tren belajar turun dibanding minggu sebelumnya.';
        }

        $hardSoon = $student->tasks()
            ->notDone()
            ->where('difficulty', Task::DIFFICULTY_HARD)
            ->whereBetween('due_date', [now()->toDateString(), now()->addDays(3)->toDateString()])
            ->count();

        if ($hardSoon > 0) {
            $reasons[] = $hardSoon.' tugas sulit harus selesai dalam 3 hari ke depan.';
        }

        // Aturan penentuan level:
        //  - "tinggi" bila banyak tugas terlambat, atau terlambat + jam belajar rendah
        //  - "sedang" bila ada minimal 1 alasan
        //  - "aman"   bila tidak ada alasan
        $level = match (true) {
            $summary['overdue'] >= 2 => 'tinggi',
            $summary['overdue'] >= 1 && $lowStudy => 'tinggi',
            $reasons !== [] => 'sedang',
            default => 'aman',
        };

        return [
            'level' => $level,
            'reasons' => $reasons,
            'weekly_minutes' => $weekly,
            'previous_week_minutes' => $previous,
        ];
    }
}
