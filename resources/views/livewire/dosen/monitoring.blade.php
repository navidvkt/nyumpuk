<div wire:poll.15s>
    <div class="page-head">
        <div>
            <h1 class="page-title">Pemantauan Mahasiswa</h1>
            <p class="muted">Pantau ritme belajar dan deteksi dini mahasiswa bimbinganmu.</p>
        </div>
    </div>

    <div class="grid grid-3">
        <x-stat-card label="Mahasiswa bimbingan" :value="$totalStudents" icon="users" tone="primary" />
        <x-stat-card label="Rata-rata jam belajar (7 hari)" :value="$averageHours.' jam'" icon="clock" tone="teal" />
        <x-stat-card label="Risiko tinggi" :value="$highRiskCount" icon="alert" tone="rose" />
    </div>

    <div class="toolbar">
        <div class="search-box">
            <x-app-icon name="search" />
            <input class="input" type="text" placeholder="Cari nama mahasiswa…"
                   wire:model.live.debounce.300ms="search">
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar bimbingan</h2>

        @forelse ($rows as $row)
            <div class="student-row" wire:key="student-{{ $row['student']->id }}">
                <div class="student-main">
                    <span class="avatar">{{ $row['student']->initials() }}</span>
                    <div>
                        <strong>{{ $row['student']->name }}</strong>
                        <span class="muted">{{ $row['student']->nim }}@if ($row['student']->programStudy), {{ $row['student']->programStudy->name }}@endif</span>
                    </div>
                </div>

                <div class="student-metrics">
                    <span title="Jam belajar 7 hari"><x-app-icon name="clock" /> {{ $row['weekly_hours'] }} jam</span>
                    <span title="Tugas terlambat"><x-app-icon name="alert" /> {{ $row['summary']['overdue'] }} telat</span>
                    <span title="Tugas aktif"><x-app-icon name="kanban" /> {{ $row['summary']['todo'] + $row['summary']['in_progress'] }} aktif</span>
                    <span title="Streak"><x-app-icon name="flame" /> {{ $row['streak'] }} hari</span>
                </div>

                <div class="student-actions">
                    <x-risk-badge :level="$row['risk']['level']" />
                    <a class="btn btn-sm btn-ghost" href="{{ route('dosen.student', $row['student']) }}" wire:navigate>
                        Detail
                    </a>
                    <button type="button" class="btn btn-sm" wire:click="openMessage({{ $row['student']->id }})">
                        <x-app-icon name="mail" /> Kirim pesan
                    </button>
                </div>
            </div>

            @if ($row['risk']['reasons'])
                <div class="student-reasons">
                    @foreach ($row['risk']['reasons'] as $reason)
                        <span class="chip">{{ $reason }}</span>
                    @endforeach
                </div>
            @endif
        @empty
            <x-empty-state title="Belum ada mahasiswa bimbingan"
                           hint="Minta admin menetapkanmu sebagai dosen wali, atau ubah kata kunci pencarian." icon="users" />
        @endforelse
    </div>

    @if ($showModal)
        <x-modal title="Kirim pesan bimbingan">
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

                    <p class="hint">Mahasiswa akan menerima pesan ini beserta notifikasi.</p>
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
