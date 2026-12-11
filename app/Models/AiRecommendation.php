<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * AiRecommendation = hasil analisis AI Study Advisor untuk seorang mahasiswa.
 * Setiap kali mahasiswa menekan "Buat rekomendasi", satu baris baru disimpan.
 *
 * "source" menandakan asal rekomendasi: "gemini" (dari API Google) atau
 * "lokal" (dihitung sendiri oleh aplikasi saat API key belum diisi).
 */
class AiRecommendation extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'summary', 'priorities', 'tips', 'source'];

    /**
     * priorities & tips disimpan sebagai JSON di database, tetapi otomatis
     * dikonversi menjadi array PHP saat dibaca. Jadi tinggal pakai seperti array biasa.
     */
    protected function casts(): array
    {
        return [
            'priorities' => 'array',
            'tips' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
