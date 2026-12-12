<div class="notif" wire:poll.10s>
    {{-- wire:poll.10s = komponen ini menyegarkan diri tiap 10 detik (realtime). --}}
    <button type="button" class="icon-btn" wire:click="toggle" aria-label="Notifikasi" aria-expanded="{{ $open ? 'true' : 'false' }}">
        <x-app-icon name="bell" />
        @if ($unreadCount > 0)
            <span class="notif-dot">{{ $unreadCount }}</span>
        @endif
    </button>

    @if ($open)
        <div class="notif-panel" wire:click.outside="toggle">
            <div class="notif-head">
                <strong>Notifikasi</strong>
                @if ($unreadCount > 0)
                    <button type="button" class="link-btn" wire:click="markAllRead">Tandai semua dibaca</button>
                @endif
            </div>

            <ul class="notif-list">
                @forelse ($notifications as $notification)
                    <li class="notif-item {{ $notification->isRead() ? '' : 'is-unread' }}" wire:key="notif-{{ $notification->id }}">
                        <div>
                            <strong>{{ $notification->title }}</strong>
                            <p>{{ $notification->body }}</p>
                            <span class="muted">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        @if (! $notification->isRead())
                            <button type="button" class="icon-btn sm" wire:click="markAsRead({{ $notification->id }})" aria-label="Tandai dibaca">
                                <x-app-icon name="check" />
                            </button>
                        @endif
                    </li>
                @empty
                    <li class="notif-empty">Belum ada notifikasi.</li>
                @endforelse
            </ul>
        </div>
    @endif
</div>
