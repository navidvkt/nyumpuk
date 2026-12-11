<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * AiAdvisorService = Penasihat Belajar AI.
 *
 * Cara kerjanya dua lapis (supaya aplikasi SELALU memberi jawaban):
 *  1. Kalau GEMINI_API_KEY diisi -> tanya Google Gemini, minta jawaban JSON.
 *  2. Kalau key kosong / koneksi gagal / jawaban aneh -> hitung rekomendasi
 *     sendiri dari data lokal (disebut "fallback"), tanpa internet.
 *
 * Jadi fitur AI tetap berfungsi walau belum punya API key.
 */
class AiAdvisorService
{
    public function __construct(private StudentAnalytics $analytics) {}

    /**
     * Hasilkan rekomendasi untuk seorang mahasiswa.
     *
     * @return array{summary:string, priorities:array<int,string>, tips:array<int,string>, source:string}
     */
    public function suggest(User $student): array
    {
        $context = $this->buildContext($student);

        return $this->askGemini($context) ?? $this->localSuggestion($context);
    }

    /**
     * Siapkan "bahan" data yang akan dikirim ke AI atau dipakai fallback.
     *
     * @return array<string,mixed>
     */
    private function buildContext(User $student): array
    {
        $pending = $student->tasks()->notDone()->with('course')->orderBy('due_date')->get();

        $overdue = $pending->filter(fn (Task $task) => $task->isOverdue())->values();
        $upcoming = $pending->reject(fn (Task $task) => $task->isOverdue())->take(5)->values();

        return [
            'overdue' => $overdue->map(fn (Task $task) => [
                'title' => $task->title,
                'course' => $task->course?->name ?? 'Umum',
                'difficulty' => $task->difficulty,
                'days_late' => $task->daysLate(),
            ])->all(),
            'upcoming' => $upcoming->map(fn (Task $task) => [
                'title' => $task->title,
                'course' => $task->course?->name ?? 'Umum',
                'difficulty' => $task->difficulty,
                'due' => $task->due_date?->toDateString(),
            ])->all(),
            'hours_this_week' => round($this->analytics->weeklyMinutes($student) / 60, 1),
            'hours_last_week' => round($this->analytics->previousWeeklyMinutes($student) / 60, 1),
            'pending' => $pending->count(),
            'difficult' => $pending->where('difficulty', Task::DIFFICULTY_HARD)->count(),
        ];
    }

    /**
     * Panggil Google Gemini. Kembalikan null bila key kosong / gagal / tidak valid,
     * supaya pemanggil bisa memakai fallback lokal.
     *
     * @param  array<string,mixed>  $context
     * @return array<string,mixed>|null
     */
    private function askGemini(array $context): ?array
    {
        $key = config('services.gemini.key');

        if (! is_string($key) || $key === '') {
            return null; // belum ada API key -> langsung pakai fallback
        }

        // Instruksi ke AI: balas HANYA JSON dengan bentuk tertentu.
        $prompt = 'Kamu penasihat belajar mahasiswa. Berdasarkan data ini, jawab dalam Bahasa Indonesia. '
            .'Balas HANYA JSON valid: {"summary":"...","priorities":["...","..."],"tips":["...","..."]}. '
            .'priorities = 2-3 materi paling prioritas minggu ini. tips = 2-3 saran manajemen waktu. '
            .'Data: '.json_encode($context, JSON_UNESCAPED_UNICODE);

        try {
            $response = Http::connectTimeout(3)          // batas waktu menyambung
                ->timeout(12)                            // batas waktu menunggu jawaban
                ->withHeaders(['x-goog-api-key' => $key])
                ->post(
                    'https://generativelanguage.googleapis.com/v1beta/models/'
                        .config('services.gemini.model', 'gemini-2.5-flash').':generateContent',
                    [
                        'contents' => [['parts' => [['text' => $prompt]]]],
                        'generationConfig' => ['temperature' => 0.4, 'maxOutputTokens' => 700],
                    ],
                );
        } catch (ConnectionException) {
            return null; // tidak ada internet / server tidak terjangkau
        }

        if (! $response->successful()) {
            return null;
        }

        // Ambil teks jawaban AI, buang penanda ```json bila ada, lalu decode JSON.
        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
        if (! is_string($text)) {
            return null;
        }

        $decoded = json_decode(trim(str_replace(['```json', '```'], '', $text)), true);

        if (! is_array($decoded) || ! $this->hasUsableRecommendation($decoded)) {
            return null;
        }

        return [
            'summary' => (string) $decoded['summary'],
            'priorities' => $this->stringList($decoded['priorities'] ?? []),
            'tips' => $this->stringList($decoded['tips'] ?? []),
            'source' => 'gemini',
        ];
    }

    /** Pastikan jawaban AI benar-benar berisi rekomendasi yang berguna. */
    private function hasUsableRecommendation(array $decoded): bool
    {
        if (! is_string($decoded['summary'] ?? null) || trim($decoded['summary']) === '') {
            return false;
        }

        if (isset($decoded['priorities']) && ! is_array($decoded['priorities'])) {
            return false;
        }

        if (isset($decoded['tips']) && ! is_array($decoded['tips'])) {
            return false;
        }

        return $this->stringList($decoded['priorities'] ?? []) !== []
            || $this->stringList($decoded['tips'] ?? []) !== [];
    }

    /**
     * Rekomendasi cadangan yang dihitung dari data lokal (tanpa internet).
     *
     * @param  array<string,mixed>  $context
     * @return array<string,mixed>
     */
    private function localSuggestion(array $context): array
    {
        $priorities = [];
        foreach ($context['overdue'] as $task) {
            $label = $task['difficulty'] === Task::DIFFICULTY_HARD ? ' (sulit)' : '';
            $priorities[] = $task['course'].': "'.$task['title'].'"'.$label
                .'. Sudah '.$task['days_late'].' hari terlambat.';
        }
        foreach ($context['upcoming'] as $task) {
            if (count($priorities) >= 3) {
                break;
            }
            $priorities[] = $task['course'].': "'.$task['title'].'". Tenggat '.$task['due'].'.';
        }
        if ($priorities === []) {
            $priorities[] = 'Belum ada tugas menumpuk. Jaga ritme belajar minggu ini.';
        }

        $tips = [];
        if ($context['hours_this_week'] < StudentAnalytics::WEEKLY_TARGET_HOURS) {
            $kurang = max(1, StudentAnalytics::WEEKLY_TARGET_HOURS - (int) $context['hours_this_week']);
            $tips[] = 'Tambah sekitar '.$kurang.' jam belajar minggu ini, dibagi 2-3 sesi 45 menit.';
        }
        if ($context['hours_last_week'] > 0 && $context['hours_this_week'] < $context['hours_last_week'] * 0.7) {
            $tips[] = 'Waktu belajarmu turun cukup banyak. Coba jadwalkan 30 menit per hari.';
        }
        if ($context['difficult'] > 0) {
            $tips[] = 'Pecah '.$context['difficult'].' tugas sulit menjadi bagian kecil 25 menit.';
        }
        $tips[] = 'Catat setiap sesi di Study Log supaya progres terlihat dan dosen bisa membantu lebih awal.';

        return [
            'summary' => count($context['overdue']).' tugas terlambat, '.$context['pending']
                .' tugas aktif, dan '.$context['hours_this_week'].' jam belajar minggu ini. '
                .'Utamakan tugas yang sudah lewat tenggat sebelum materi baru.',
            'priorities' => array_slice($priorities, 0, 3),
            'tips' => $tips,
            'source' => 'lokal',
        ];
    }

    /** @return array<int,string> */
    private function stringList(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(
            $value,
            fn (mixed $item) => is_string($item) && trim($item) !== '',
        ));
    }
}
