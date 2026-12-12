<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User = satu akun yang bisa login.
 *
 * Ada 3 peran (role): admin, dosen, mahasiswa.
 * Peran disimpan di kolom "role" (berupa teks), bukan tabel terpisah,
 * supaya sederhana. Konsekuensinya, pengecekan akses dilakukan lewat
 * method isAdmin()/isDosen()/isMahasiswa() dan middleware EnsureRole.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_DOSEN = 'dosen';

    public const ROLE_MAHASISWA = 'mahasiswa';

    public const ROLES = [self::ROLE_ADMIN, self::ROLE_DOSEN, self::ROLE_MAHASISWA];

    /**
     * Kolom yang boleh diisi massal (mis. User::create([...])).
     * Kolom di luar daftar ini akan diabaikan demi keamanan.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim',
        'program_study_id',
        'phone',
        'is_active',
    ];

    /** Kolom yang tidak boleh ikut tampil saat data dikonversi ke array/JSON. */
    protected $hidden = ['password', 'remember_token'];

    /** Konversi tipe otomatis. 'password' => 'hashed' artinya otomatis di-hash. */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ---------------------------------------------------------------------
    // Relasi (hubungan antar tabel)
    // ---------------------------------------------------------------------

    /** Program studi milik mahasiswa. */
    public function programStudy(): BelongsTo
    {
        return $this->belongsTo(ProgramStudy::class);
    }

    /** Semua tugas milik mahasiswa ini. */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /** Semua catatan belajar milik mahasiswa ini. */
    public function studyLogs(): HasMany
    {
        return $this->hasMany(StudyLog::class);
    }

    /** Riwayat rekomendasi AI milik mahasiswa ini. */
    public function aiRecommendations(): HasMany
    {
        return $this->hasMany(AiRecommendation::class);
    }

    /** Notifikasi milik user ini. */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /** Pesan bimbingan yang DIKIRIM oleh dosen ini. */
    public function guidanceSent(): HasMany
    {
        return $this->hasMany(GuidanceMessage::class, 'dosen_id');
    }

    /** Pesan bimbingan yang DITERIMA mahasiswa ini. */
    public function guidanceReceived(): HasMany
    {
        return $this->hasMany(GuidanceMessage::class, 'mahasiswa_id');
    }

    /**
     * Daftar mahasiswa yang dibimbing (wali) oleh dosen ini.
     * Hubungan many-to-many lewat tabel perantara "mentorships".
     */
    public function mentoredStudents(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'mentorships', 'dosen_id', 'mahasiswa_id')
            ->withTimestamps();
    }

    /** Daftar dosen wali dari mahasiswa ini. */
    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'mentorships', 'mahasiswa_id', 'dosen_id')
            ->withTimestamps();
    }

    // ---------------------------------------------------------------------
    // Pembantu (helper)
    // ---------------------------------------------------------------------

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDosen(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    public function isMahasiswa(): bool
    {
        return $this->role === self::ROLE_MAHASISWA;
    }

    /** Nama route halaman utama sesuai peran (dipakai setelah login). */
    public function homeRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.users',
            self::ROLE_DOSEN => 'dosen.monitoring',
            default => 'student.dashboard',
        };
    }

    /** Inisial nama untuk avatar (mis. "Andi Saputra" => "AS"). */
    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];

        return collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }
}
