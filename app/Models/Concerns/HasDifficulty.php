<?php

namespace App\Models\Concerns;

/**
 * Trait kecil yang dipakai bersama oleh Task dan StudyLog.
 *
 * Kenapa dipakai? Baik tugas (Task) maupun catatan belajar (StudyLog)
 * sama-sama punya kolom "difficulty" (tingkat kesulitan) dengan pilihan
 * yang identik. Daripada menulis ulang daftar & label di dua tempat,
 * kita tulis sekali di sini lalu "pakai" (use) di kedua model.
 */
trait HasDifficulty
{
    /** Nilai yang disimpan ke database. */
    public const DIFFICULTY_EASY = 'mudah';

    public const DIFFICULTY_MEDIUM = 'sedang';

    public const DIFFICULTY_HARD = 'sulit';

    /** Daftar semua pilihan (dipakai untuk validasi & dropdown). */
    public const DIFFICULTIES = [
        self::DIFFICULTY_EASY,
        self::DIFFICULTY_MEDIUM,
        self::DIFFICULTY_HARD,
    ];

    /**
     * Ubah nilai database (mis. "sulit") menjadi label yang enak dibaca ("Sulit").
     */
    public function difficultyLabel(): string
    {
        return match ($this->difficulty) {
            self::DIFFICULTY_EASY => 'Mudah',
            self::DIFFICULTY_HARD => 'Sulit',
            default => 'Sedang',
        };
    }
}
