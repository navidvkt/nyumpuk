<div wire:poll.15s>
    <div class="page-head">
        <div>
            <a class="link-btn" href="{{ route('dosen.monitoring') }}" wire:navigate>Kembali ke pemantauan</a>
            <h1 class="page-title">{{ $student->name }}</h1>
            <p class="muted">{{ $student->nim }}@if ($student->programStudy), {{ $student->programStudy->name }}@endif</p>
        </div>
        <button type="button" class="btn btn-primary" wire:click="openMessage">
            <x-app-icon name="mail" /> Kirim pesan
        </button>
    </div>

    {{-- Status risiko (bukti untuk bimbingan). --}}
    <div class="callout callout-{{ $risk['level'] === 'tinggi' ? 'rose' : ($risk['level'] === 'sedang' ? 'accent' : 'teal') }}">
        <x-app-icon name="alert" />
        <div>
            <strong>Status: {{ ['tinggi' => 'Risiko tinggi', 'sedang' => 'Perlu dipantau', 'aman' => 'Aman'][$risk['level']] }}</strong>
            @if ($risk['reasons'])
                <ul class="alert-list">
                    @foreach ($risk['reasons'] as $reason)
                        <li>{{ $reason }}</li>
                    @endforeach
                </ul>
            @else
                <p>Ritme belajar dan tugas mahasiswa dalam kondisi baik.</p>
            @endif
        </div>
    </div>

    <div class="grid grid-4">
        <x-stat-card label="Jam belajar (7 hari)" :value="$weeklyHours.' jam'" icon="clock" tone="primary" />
        <x-stat-card label="Sedang dikerjakan" :value="$summary['in_progress']" icon="kanban" tone="accent" />
        <x-stat-card label="Tugas selesai" :value="$summary['done']" icon="check" tone="teal" />
        <x-stat-card label="Terlambat" :value="$summary['overdue']" icon="alert" tone="rose" />
    </div>

    <div class="grid grid-2">
        <div class="card">
            <h2 class="card-title">Tren belajar 7 hari terakhir</h2>
            <x-line-chart :series="$series" unit="jam" />
        </div>

        <div class="card">
            <h2 class="card-title">Status tugas</h2>
            <x-donut-chart center-label="tugas" :segments="[
                ['label' => 'Selesai', 'value' => $summary['done'], 'tone' => 'teal'],
                ['label' => 'Dikerjakan', 'value' => $summary['in_progress'], 'tone' => 'primary'],
                ['label' => 'Belum', 'value' => $summary['todo'], 'tone' => 'accent'],
            ]" />
        </div>
    </div>

    <div class="grid grid-2">
        {{-- Daftar tugas mahasiswa --}}
        <div class="card">
            <h2 class="card-title">Papan tugas</h2>
            @forelse ($tasks as $task)
                <div class="task-row" wire:key="t-{{ $task->id }}">
                    <div class="task-row-main">
                        <strong>{{ $task->title }}</strong>
                        <span class="muted">{{ $task->course?->name ?? 'Umum' }}, {{ $task->statusLabel() }}</span>
                    </div>
                    <div class="task-row-meta">
                        <x-difficulty-badge :difficulty="$task->difficulty" />
                        @if ($task->isOverdue())
                            <x-badge tone="danger">Telat {{ $task->daysLate() }}h</x-badge>
                        @endif
                    </div>
                </div>
            @empty
                <x-empty-state title="Belum ada tugas" icon="kanban" />
            @endforelse
        </div>

        {{-- Riwayat Study Log --}}
        <div class="card">
            <h2 class="card-title">Riwayat belajar</h2>
            @forelse ($logs as $log)
                <div class="task-row" wire:key="l-{{ $log->id }}">
                    <div class="task-row-main">
                        <strong>{{ $log->topic }}</strong>
                        <span class="muted">{{ $log->course?->name ?? 'Umum' }}, {{ $log->studied_at->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="task-row-meta">
                        <span class="badge badge-primary tabular">{{ $log->minutes }} menit</span>
                    </div>
                </div>
            @empty
                <x-empty-state title="Belum ada riwayat belajar" icon="clock" />
            @endforelse
        </div>
    </div>

    @if ($showModal)
        <x-modal title="Kirim pesan ke {{ $student->name }}">
            <form wire:submit="sendMessage">
                <div class="modal-body">
                    <div class="field">
                        <label class="label" for="msg-subject">Subjek</label>
                        <input id="msg-subject" class="input" type="text" wire:model="subject" autofocus>
                        @error('subject') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="msg-body">Isi pesan</label>
                        <textarea id="msg-body" class="textarea" rows="5" wire:model="body"
                                  placeholder="Sampaikan arahan atau tanyakan kendala mahasiswa…"></textarea>
                        @error('body') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="modal-foot">
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-ghost" wire:click="closeModal">Batal</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Kirim</span><span wire:loading>Mengirim…</span>
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
</div>
