<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ProgramStudy = data master program studi (mis. "Teknik Informatika").
 * Dikelola oleh Admin dan dipakai untuk menandai mahasiswa & mata kuliah.
 */
class ProgramStudy extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'description'];

    /** Mata kuliah yang termasuk dalam program studi ini. */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    /** Mahasiswa yang terdaftar di program studi ini. */
    public function students(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
