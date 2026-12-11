<?php

namespace App\Models;

use App\Models\Concerns\HasDifficulty;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Task = satu kartu tugas di papan Kanban milik seorang mahasiswa.
 *
 * Punya dua "status kolom":
 *   - todo        (belum dikerjakan)
 *   - in_progress (sedang dikerjakan)
 *   - done        (selesai)
 */
class Task extends Model
{
    use HasDifficulty, HasFactory;

    public const STATUS_TODO = 'todo';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_DONE = 'done';

    public const STATUSES = [self::STATUS_TODO, self::STATUS_IN_PROGRESS, self::STATUS_DONE];

    protected $fillable = [
        'user_id',
        'course_id',
        'title',
        'description',
        'difficulty',
        'status',
        'due_date',
        'completed_at',
        'position',
    ];

    /** due_date dibaca sebagai tanggal, completed_at sebagai tanggal+waktu. */
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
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

    // ---------------------------------------------------------------------
    // Scope = potongan query yang bisa dipakai berulang (mis. Task::overdue()).
    // ---------------------------------------------------------------------

    /** Tugas yang belum selesai (masih di To-Do atau In Progress). */
    public function scopeNotDone(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_DONE);
    }

    /** Tugas yang belum selesai DAN sudah melewati tenggat waktu. */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->notDone()
            ->whereNotNull('due_date')
            ->where('due_date', '<', now());
    }

    // ---------------------------------------------------------------------
    // Helper
    // ---------------------------------------------------------------------

    /** Apakah tugas ini terlambat? */
    public function isOverdue(): bool
    {
        return $this->status !== self::STATUS_DONE
            && $this->due_date !== null
            && $this->due_date->isPast();
    }

    /** Berapa hari keterlambatannya (0 kalau belum lewat tenggat). */
    public function daysLate(): int
    {
        if ($this->due_date === null) {
            return 0;
        }

        return max(0, (int) $this->due_date->startOfDay()->diffInDays(now()->startOfDay()));
    }

    /** Label status untuk tampilan (mis. "In Progress"). */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_IN_PROGRESS => 'Dikerjakan',
            self::STATUS_DONE => 'Selesai',
            default => 'Belum',
        };
    }
}
