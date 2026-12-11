<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * GuidanceMessage = pesan bimbingan dari dosen ke mahasiswa.
 * Dipakai pada fitur "Pesan Dosen": dosen memberi arahan, mahasiswa membacanya.
 */
class GuidanceMessage extends Model
{
    use HasFactory;

    protected $fillable = ['dosen_id', 'mahasiswa_id', 'subject', 'body', 'read_at'];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /** Dosen pengirim. */
    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    /** Mahasiswa penerima. */
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    /** Sudah dibaca mahasiswa atau belum. */
    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
