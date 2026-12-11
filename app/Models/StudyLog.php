<?php

namespace App\Models;

use App\Models\Concerns\HasDifficulty;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * StudyLog = satu catatan sesi belajar mahasiswa.
 * Contoh: "Belajar Basis Data selama 45 menit, materi JOIN, tingkat sedang."
 *
 * Data inilah yang diolah menjadi grafik dan menjadi bahan analisis AI.
 */
class StudyLog extends Model
{
    use HasDifficulty, HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'topic',
        'minutes',
        'difficulty',
        'studied_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'studied_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** Catatan belajar pada rentang tanggal tertentu (termasuk batas). */
    public function scopeStudiedBetween(Builder $query, $start, $end): Builder
    {
        return $query->whereBetween('studied_at', [$start, $end]);
    }
}
