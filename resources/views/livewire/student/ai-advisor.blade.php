<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">AI Study Advisor</h1>
            <p class="muted">Biarkan AI membaca tugas dan catatan belajarmu, lalu memberi prioritas minggu ini.</p>
        </div>
        <button type="button" class="btn btn-primary" wire:click="generate" wire:loading.attr="disabled">
            <x-app-icon name="spark" />
            <span wire:loading.remove>Buat rekomendasi</span>
            <span wire:loading>AI sedang berpikir…</span>
        </button>
    </div>

    {{-- Info status: apakah memakai Gemini atau analisis lokal. --}}
    <div class="callout {{ $hasKey ? 'callout-teal' : 'callout-accent' }}">
        <x-app-icon name="bulb" />
        <p>
            @if ($hasKey)
                Terhubung ke <b>Google Gemini</b>. Rekomendasi dibuat oleh AI.
            @else
                <b>Mode lokal</b> aktif (belum ada API key Gemini). Rekomendasi dihitung dari data tugas
                dan Study Log milikmu. Untuk memakai Gemini, isi <code>GEMINI_API_KEY</code> di file <code>.env</code>.
            @endif
        </p>
    </div>

    @if ($latest)
        <div class="card card-accent">
            <div class="card-head-row">
                <h2 class="card-title">Rekomendasi terbaru</h2>
                <x-badge :tone="$latest->source === 'gemini' ? 'primary' : 'muted'">
                    {{ $latest->source === 'gemini' ? 'Gemini' : 'Lokal' }}
                </x-badge>
            </div>

            <p class="ai-summary">{{ $latest->summary }}</p>

            <div class="grid grid-2">
                <div>
                    <h3 class="mini-title">Prioritas belajar</h3>
                    <ul class="numbered">
                        @foreach ($latest->priorities as $priority)
                            <li>{{ $priority }}</li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="mini-title">Tips manajemen waktu</h3>
                    <ul class="check-list">
                        @foreach ($latest->tips as $tip)
                            <li><x-app-icon name="check" /> {{ $tip }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <span class="muted">Dibuat {{ $latest->created_at->diffForHumans() }}</span>
        </div>
    @else
        <x-empty-state title="Belum ada rekomendasi"
                       hint="Tekan “Buat rekomendasi” untuk analisis pertama dari AI." icon="spark" />
    @endif

    @if ($history->count() > 1)
        <div class="card">
            <div class="card-head-row">
                <h2 class="card-title">Riwayat</h2>
                <button type="button" class="link-btn danger" wire:click="clearHistory"
                        wire:confirm="Hapus semua riwayat rekomendasi?">Kosongkan</button>
            </div>

            @foreach ($history as $item)
                <div class="history-row" wire:key="ai-{{ $item->id }}">
                    <div>
                        <strong>{{ \Illuminate\Support\Str::limit($item->summary, 90) }}</strong>
                        <span class="muted">{{ $item->created_at->diffForHumans() }}, {{ $item->source }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
