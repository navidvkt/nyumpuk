<div wire:poll.10s>
    {{-- Kartu sapaan (hero) berisi streak belajar. --}}
    <section class="hero">
        <div class="hero-main">
            <span class="eyebrow">Halo, {{ auth()->user()->name }}</span>
            <h1 class="hero-title">A calmer,<br>brighter study day.</h1>
            <p class="hero-note">Satu tugas, satu sesi. Mulai dari yang paling mendesak hari ini.</p>
        </div>
        <div class="hero-streak">
            <x-app-icon name="flame" />
            <strong class="tabular">{{ $streak }}</strong>
            <span>hari beruntun</span>
        </div>
    </section>

    {{-- Empat kartu angka ringkas. --}}
    <div class="grid grid-4">
        <x-stat-card label="Jam belajar (7 hari)" :value="$weeklyHours.' jam'" icon="clock" tone="primary"
                     :hint="$previousHours > 0 ? 'Minggu lalu '.$previousHours.' jam' : null" />
        <x-stat-card label="Sedang dikerjakan" :value="$summary['in_progress']" icon="kanban" tone="accent" />
        <x-stat-card label="Tugas selesai" :value="$summary['done']" icon="check" tone="teal" />
        <x-stat-card label="Tugas terlambat" :value="$summary['overdue']" icon="alert" tone="rose" />
    </div>

    {{-- Peringatan dini (early warning) bila ada masalah. --}}
    @if ($risk['level'] !== 'aman')
        <div class="alert alert-{{ $risk['level'] === 'tinggi' ? 'danger' : 'warning' }} alert-block">
            <x-app-icon name="alert" />
            <div>
                <strong>{{ $risk['level'] === 'tinggi' ? 'Perlu perhatian segera' : 'Jaga ritme belajarmu' }}</strong>
                <ul class="alert-list">
                    @foreach ($risk['reasons'] as $reason)
                        <li>{{ $reason }}</li>
                    @endforeach
                </ul>
                <a class="link-btn" href="{{ route('student.ai') }}" wire:navigate>
                    Lihat rekomendasi AI <x-app-icon name="arrow" />
                </a>
            </div>
        </div>
    @endif

    {{-- Dua grafik: tren belajar & status tugas. --}}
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

    {{-- Daftar tugas terdekat. --}}
    <div class="card">
        <div class="card-head-row">
            <h2 class="card-title">Tugas terdekat</h2>
            <a class="link-btn" href="{{ route('student.kanban') }}" wire:navigate>Buka papan <x-app-icon name="arrow" /></a>
        </div>

        @forelse ($upcoming as $task)
            <div class="task-row" wire:key="upcoming-{{ $task->id }}">
                <div class="task-row-main">
                    <strong>{{ $task->title }}</strong>
                    <span class="muted">{{ $task->course?->name ?? 'Umum' }}</span>
                </div>
                <div class="task-row-meta">
                    <x-difficulty-badge :difficulty="$task->difficulty" />
                    @if ($task->due_date)
                        <span class="muted tabular">{{ $task->due_date->translatedFormat('d M') }}</span>
                    @endif
                    @if ($task->isOverdue())
                        <x-badge tone="danger">Terlambat {{ $task->daysLate() }} hari</x-badge>
                    @endif
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada tugas aktif" hint="Tambahkan tugas di papan Kanban untuk mulai memantau." icon="check" />
        @endforelse
    </div>
</div>
