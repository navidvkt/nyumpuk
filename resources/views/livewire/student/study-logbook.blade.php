<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">Study Log</h1>
            <p class="muted">Catat durasi dan materi belajar agar progresmu terukur.</p>
        </div>
        <button type="button" class="btn btn-primary" wire:click="openCreate">
            <x-app-icon name="plus" /> Catat belajar
        </button>
    </div>

    <div class="grid grid-2">
        <x-stat-card label="Belajar hari ini" :value="round($todayMinutes / 60, 1).' jam'" icon="clock" tone="primary" />
        <x-stat-card label="Belajar 7 hari terakhir" :value="round($weekMinutes / 60, 1).' jam'" icon="chart" tone="teal" />
    </div>

    <div class="card">
        <h2 class="card-title">Catatan terbaru</h2>

        @forelse ($logs as $log)
            <div class="log-row" wire:key="log-{{ $log->id }}">
                <div class="log-main">
                    <strong>{{ $log->topic }}</strong>
                    <span class="muted">{{ $log->course?->name ?? 'Umum' }}, {{ $log->studied_at->translatedFormat('d M Y') }}</span>
                    @if ($log->notes)
                        <p class="log-notes">{{ $log->notes }}</p>
                    @endif
                </div>

                <div class="log-meta">
                    <span class="badge badge-primary tabular">{{ $log->minutes }} menit</span>
                    <x-difficulty-badge :difficulty="$log->difficulty" />
                    <button type="button" class="icon-btn sm" wire:click="editLog({{ $log->id }})" aria-label="Ubah">
                        <x-app-icon name="edit" />
                    </button>
                    <button type="button" class="icon-btn sm danger" wire:click="deleteLog({{ $log->id }})"
                            wire:confirm="Hapus catatan belajar ini?" aria-label="Hapus">
                        <x-app-icon name="trash" />
                    </button>
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada catatan belajar"
                           hint="Mulai catat sesi belajar pertamamu dengan tombol di kanan atas." icon="clock" />
        @endforelse
    </div>

    @if ($showModal)
        <x-modal :title="$editingId ? 'Ubah Catatan Belajar' : 'Catat Belajar'">
            <form wire:submit="saveLog">
                <div class="modal-body">
                    <div class="field">
                        <label class="label" for="log-topic">Materi / topik</label>
                        <input id="log-topic" class="input" type="text" wire:model="topic" placeholder="mis. JOIN dan Agregasi SQL" autofocus>
                        @error('topic') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label class="label" for="log-course">Mata kuliah</label>
                            <select id="log-course" class="select" wire:model="courseId">
                                <option value="">Umum</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="label" for="log-date">Tanggal</label>
                            <input id="log-date" class="input" type="date" wire:model="studiedAt">
                            @error('studiedAt') <span class="error-text">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label class="label" for="log-minutes">Durasi (menit)</label>
                            <input id="log-minutes" class="input" type="number" min="5" max="600" wire:model="minutes">
                            @error('minutes') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="field">
                            <label class="label" for="log-difficulty">Tingkat kesulitan</label>
                            <select id="log-difficulty" class="select" wire:model="difficulty">
                                <option value="mudah">Mudah</option>
                                <option value="sedang">Sedang</option>
                                <option value="sulit">Sulit</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label" for="log-notes">Catatan (opsional)</label>
                        <textarea id="log-notes" class="textarea" rows="3" wire:model="notes" placeholder="Kendala atau hal yang dipahami."></textarea>
                    </div>
                </div>

                <div class="modal-foot">
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-ghost" wire:click="closeModal">Batal</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Simpan</span><span wire:loading>Menyimpan…</span>
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
</div>
