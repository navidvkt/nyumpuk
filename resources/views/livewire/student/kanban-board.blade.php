<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">Papan Tugas</h1>
            <p class="muted">Tarik kartu ke kolom lain untuk memindahkan tugas. Klik kartu untuk mengubah.</p>
        </div>
        <button type="button" class="btn btn-primary" wire:click="openCreate">
            <x-app-icon name="plus" /> Tugas baru
        </button>
    </div>

    {{-- Pencarian & filter --}}
    <div class="toolbar">
        <div class="search-box">
            <x-app-icon name="search" />
            <input class="input" type="text" placeholder="Cari judul tugas…"
                   wire:model.live.debounce.300ms="search">
        </div>

        <select class="select" wire:model.live="difficultyFilter">
            <option value="">Semua tingkat kesulitan</option>
            <option value="mudah">Mudah</option>
            <option value="sedang">Sedang</option>
            <option value="sulit">Sulit</option>
        </select>
    </div>

    @php
        // Judul & warna tiap kolom.
        $columnMeta = [
            'todo' => ['Belum', 'accent'],
            'in_progress' => ['Dikerjakan', 'primary'],
            'done' => ['Selesai', 'teal'],
        ];
    @endphp

    {{--
        Papan Kanban. Logika drag & drop ditulis di Alpine (x-data):
        - start(id)     : menyimpan id kartu yang mulai diseret.
        - over(status)  : menandai kolom yang sedang dilewati (untuk highlight).
        - drop(event,status) : menghitung posisi jatuh, memindahkan kartu di layar
                               lebih dulu (supaya terasa instan), lalu simpan ke server.
    --}}
    <div class="kanban" x-data="{
            dragging: null,
            overColumn: null,
            start(id) { this.dragging = id; },
            end() { this.dragging = null; this.overColumn = null; },
            over(status) { this.overColumn = status; },
            leave(status) { if (this.overColumn === status) { this.overColumn = null; } },
            drop(event, status) {
                if (this.dragging === null) { return; }

                const column = event.currentTarget;
                const container = column.querySelector('.kanban-cards');
                const others = Array.from(container.querySelectorAll('.kcard'))
                    .filter((el) => el.dataset.id != this.dragging);

                // Cari indeks sisip: kartu pertama yang titik tengahnya di bawah kursor.
                let index = others.length;
                for (let i = 0; i < others.length; i++) {
                    const box = others[i].getBoundingClientRect();
                    if (event.clientY < box.top + box.height / 2) { index = i; break; }
                }

                // Pindahkan kartu di layar lebih dulu (optimistis) agar terasa mulus.
                let dragged = null;
                document.querySelectorAll('.kcard').forEach((el) => {
                    if (el.dataset.id == this.dragging) { dragged = el; }
                });
                if (dragged) { container.insertBefore(dragged, others[index] || null); }

                // Simpan ke server. Livewire lalu menyelaraskan tampilan.
                this.$wire.moveTask(this.dragging, status, index);

                this.dragging = null;
                this.overColumn = null;
            }
        }">
        @foreach ($columns as $status => $tasks)
            @php [$label, $tone] = $columnMeta[$status]; @endphp
            <section class="kanban-col"
                     :class="overColumn === '{{ $status }}' ? 'is-over' : ''"
                     @dragover.prevent="over('{{ $status }}')"
                     @dragleave="leave('{{ $status }}')"
                     @drop.prevent="drop($event, '{{ $status }}')">
                <header class="kanban-col-head">
                    <span class="col-dot tone-{{ $tone }}"></span>
                    <strong>{{ $label }}</strong>
                    <span class="count">{{ $tasks->count() }}</span>
                    <button type="button" class="icon-btn sm" wire:click="openCreate('{{ $status }}')"
                            aria-label="Tambah tugas ke {{ $label }}">
                        <x-app-icon name="plus" />
                    </button>
                </header>

                <div class="kanban-cards">
                    @forelse ($tasks as $task)
                        <article class="kcard" wire:key="task-{{ $task->id }}" data-id="{{ $task->id }}"
                                 draggable="true"
                                 @dragstart="start({{ $task->id }})"
                                 @dragend="end()"
                                 :class="dragging == {{ $task->id }} ? 'is-dragging' : ''">
                            <h3>{{ $task->title }}</h3>

                            <div class="kcard-tags">
                                <x-difficulty-badge :difficulty="$task->difficulty" />
                                @if ($task->course)
                                    <span class="tag">{{ $task->course->name }}</span>
                                @endif
                            </div>

                            @if ($task->due_date)
                                <div class="kcard-due {{ $task->isOverdue() ? 'is-overdue' : '' }}">
                                    <x-app-icon name="calendar" />
                                    <span>{{ $task->due_date->translatedFormat('d M Y') }}</span>
                                    @if ($task->isOverdue())
                                        <x-badge tone="danger">{{ $task->daysLate() }} hari lewat</x-badge>
                                    @endif
                                </div>
                            @endif

                            <div class="kcard-actions">
                                <button type="button" class="icon-btn sm" wire:click="editTask({{ $task->id }})" aria-label="Ubah">
                                    <x-app-icon name="edit" />
                                </button>
                                <button type="button" class="icon-btn sm danger" wire:click="deleteTask({{ $task->id }})"
                                        wire:confirm="Hapus tugas ini?" aria-label="Hapus">
                                    <x-app-icon name="trash" />
                                </button>
                            </div>
                        </article>
                    @empty
                        <p class="kanban-empty">Kosong. Tarik kartu ke sini atau tekan tombol tambah.</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>

    {{-- Modal tambah / ubah tugas. --}}
    @if ($showModal)
        <x-modal :title="$editingTaskId ? 'Ubah Tugas' : 'Tugas Baru'">
            <form wire:submit="saveTask">
                <div class="modal-body">
                    <div class="field">
                        <label class="label" for="kb-title">Judul tugas</label>
                        <input id="kb-title" class="input" type="text" wire:model="title" placeholder="mis. Laporan Praktikum Basis Data" autofocus>
                        @error('title') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label class="label" for="kb-course">Mata kuliah</label>
                            <select id="kb-course" class="select" wire:model="courseId">
                                <option value="">Umum</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="label" for="kb-difficulty">Tingkat kesulitan</label>
                            <select id="kb-difficulty" class="select" wire:model="difficulty">
                                <option value="mudah">Mudah</option>
                                <option value="sedang">Sedang</option>
                                <option value="sulit">Sulit</option>
                            </select>
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label class="label" for="kb-due">Tenggat</label>
                            <input id="kb-due" class="input" type="date" wire:model="dueDate">
                            @error('dueDate') <span class="error-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="field">
                            <label class="label" for="kb-status">Kolom</label>
                            <select id="kb-status" class="select" wire:model="status">
                                <option value="todo">Belum</option>
                                <option value="in_progress">Dikerjakan</option>
                                <option value="done">Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label" for="kb-desc">Catatan (opsional)</label>
                        <textarea id="kb-desc" class="textarea" rows="3" wire:model="description" placeholder="Detail tugas, link referensi, dll."></textarea>
                    </div>
                </div>

                <div class="modal-foot">
                    @if ($editingTaskId)
                        <button type="button" class="btn btn-ghost danger" wire:click="deleteTask({{ $editingTaskId }})"
                                wire:confirm="Hapus tugas ini?">
                            <x-app-icon name="trash" /> Hapus
                        </button>
                    @endif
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
