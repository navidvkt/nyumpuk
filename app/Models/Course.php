<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Course = mata kuliah (mis. "Basis Data").
 * Dipakai mahasiswa saat membuat tugas dan mencatat sesi belajar.
 */
class Course extends Model
{
    use HasFactory;

    protected $fillable = ['program_study_id', 'code', 'name', 'credits'];

    /** Program studi induk (boleh kosong untuk mata kuliah umum). */
    public function programStudy(): BelongsTo
    {
        return $this->belongsTo(ProgramStudy::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function studyLogs(): HasMany
    {
        return $this->hasMany(StudyLog::class);
    }
}
