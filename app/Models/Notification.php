<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Notification = notifikasi in-app milik seorang user.
 *
 * Ditampilkan di ikon lonceng pada bilah atas. Karena halaman memakai
 * "wire:poll" (lihat notification-bell.blade.php), jumlah notifikasi
 * ikut ter-update otomatis tanpa me-refresh halaman (efek realtime).
 */
class Notification extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'type', 'title', 'body', 'link', 'read_at'];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Hanya notifikasi yang belum dibaca. */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
