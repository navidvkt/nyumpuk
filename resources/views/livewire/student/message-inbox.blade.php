<div wire:poll.10s>
    {{-- Daftar pesan dari dosen. Karena memakai wire:poll, pesan baru muncul otomatis. --}}
    <div class="page-head">
        <div>
            <h1 class="page-title">Pesan Dosen</h1>
            <p class="muted">Arahan dan bimbingan dari dosen walimu.</p>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Kotak masuk ({{ $messages->count() }})</h2>

        @forelse ($messages as $message)
            <article class="msg-row {{ $message->isRead() ? '' : 'is-unread' }}" wire:key="msg-{{ $message->id }}">
                <button type="button" class="msg-head" wire:click="open({{ $message->id }})">
                    <span class="avatar sm">{{ $message->dosen->initials() }}</span>
                    <span class="msg-head-text">
                        <strong>{{ $message->subject ?: 'Pesan bimbingan' }}</strong>
                        <span class="muted">{{ $message->dosen->name }}, {{ $message->created_at->diffForHumans() }}</span>
                    </span>
                    @if (! $message->isRead())
                        <x-badge tone="primary">Baru</x-badge>
                    @endif
                </button>

                @if ($opened && $opened->id === $message->id)
                    <div class="msg-body">{{ $message->body }}</div>
                @endif
            </article>
        @empty
            <x-empty-state title="Belum ada pesan" hint="Dosen walimu belum mengirim pesan." icon="mail" />
        @endforelse
    </div>
</div>
