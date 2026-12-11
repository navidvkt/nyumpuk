<?php

namespace App\Livewire\Shared;

use App\Models\Notification;
use Livewire\Component;

/**
 * NotificationBell = ikon lonceng di bilah atas.
 *
 * REALTIME: view-nya memakai "wire:poll.5s" sehingga komponen ini otomatis
 * me-render ulang setiap 5 detik. Jadi kalau dosen mengirim pesan baru,
 * lonceng mahasiswa ikut berubah tanpa perlu me-refresh halaman.
 */
class NotificationBell extends Component
{
    /** Apakah panel daftar notifikasi sedang terbuka. */
    public bool $open = false;

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    /** Tandai satu notifikasi sebagai sudah dibaca. */
    public function markAsRead(int $id): void
    {
        Notification::where('user_id', auth()->id())->whereKey($id)->update(['read_at' => now()]);
    }

    /** Tandai semua notifikasi sebagai sudah dibaca. */
    public function markAllRead(): void
    {
        Notification::where('user_id', auth()->id())->whereNull('read_at')->update(['read_at' => now()]);
    }

    public function render()
    {
        $query = Notification::where('user_id', auth()->id());

        return view('livewire.shared.notification-bell', [
            'notifications' => (clone $query)->latest()->take(8)->get(),
            'unreadCount' => (clone $query)->whereNull('read_at')->count(),
        ]);
    }
}
