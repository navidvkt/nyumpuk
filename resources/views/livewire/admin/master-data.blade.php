<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">Data Master</h1>
            <p class="muted">Kelola program studi dan mata kuliah agar penamaan konsisten.</p>
        </div>
    </div>

    {{-- Tab: Program Studi / Mata Kuliah --}}
    <div class="tabs">
        <button type="button" class="tab {{ $tab === 'program' ? 'active' : '' }}" wire:click="$set('tab', 'program')">Program Studi</button>
        <button type="button" class="tab {{ $tab === 'courses' ? 'active' : '' }}" wire:click="$set('tab', 'courses')">Mata Kuliah</button>
    </div>

    @if ($tab === 'program')
        <div class="grid grid-2">
            {{-- Form program studi --}}
            <form wire:submit="saveProgram" class="card">
                <h2 class="card-title">{{ $editingProgramId ? 'Ubah Program Studi' : 'Tambah Program Studi' }}</h2>

                <div class="field">
                    <label class="label" for="program-code">Kode</label>
                    <input id="program-code" class="input" type="text" wire:model="programCode" placeholder="mis. IF">
                    @error('programCode') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="program-name">Nama</label>
                    <input id="program-name" class="input" type="text" wire:model="programName" placeholder="mis. Teknik Informatika">
                    @error('programName') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="program-desc">Deskripsi (opsional)</label>
                    <textarea id="program-desc" class="textarea" rows="3" wire:model="programDescription"></textarea>
                </div>

                <div class="form-actions">
                    @if ($editingProgramId)
                        <button type="button" class="btn btn-ghost" wire:click="resetProgram">Batal</button>
                    @endif
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Simpan</span><span wire:loading>Menyimpan…</span>
                    </button>
                </div>
            </form>

            {{-- Daftar program studi --}}
            <div class="card">
                <h2 class="card-title">Daftar Program Studi ({{ $programs->count() }})</h2>
                @forelse ($programs as $program)
                    <div class="data-row" wire:key="program-{{ $program->id }}">
                        <div>
                            <strong>{{ $program->name }}</strong>
                            <span class="muted">{{ $program->code }}, {{ $program->courses_count }} mata kuliah</span>
                        </div>
                        <div class="row-actions">
                            <button type="button" class="icon-btn sm" wire:click="editProgram({{ $program->id }})" aria-label="Ubah">
                                <x-app-icon name="edit" />
                            </button>
                            <button type="button" class="icon-btn sm danger" wire:click="deleteProgram({{ $program->id }})"
                                    wire:confirm="Hapus program studi ini?" aria-label="Hapus">
                                <x-app-icon name="trash" />
                            </button>
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Belum ada program studi" icon="layers" />
                @endforelse
            </div>
        </div>
    @else
        <div class="grid grid-2">
            {{-- Form mata kuliah --}}
            <form wire:submit="saveCourse" class="card">
                <h2 class="card-title">{{ $editingCourseId ? 'Ubah Mata Kuliah' : 'Tambah Mata Kuliah' }}</h2>

                <div class="field">
                    <label class="label" for="course-code">Kode</label>
                    <input id="course-code" class="input" type="text" wire:model="courseCode" placeholder="mis. IF102">
                    @error('courseCode') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="course-name">Nama</label>
                    <input id="course-name" class="input" type="text" wire:model="courseName" placeholder="mis. Basis Data">
                    @error('courseName') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="field-row">
                    <div class="field">
                        <label class="label" for="course-program">Program studi</label>
                        <select id="course-program" class="select" wire:model="courseProgramId">
                            <option value="">Umum</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->id }}">{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label class="label" for="course-credits">SKS</label>
                        <input id="course-credits" class="input" type="number" min="1" max="10" wire:model="courseCredits">
                        @error('courseCredits') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-actions">
                    @if ($editingCourseId)
                        <button type="button" class="btn btn-ghost" wire:click="resetCourse">Batal</button>
                    @endif
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Simpan</span><span wire:loading>Menyimpan…</span>
                    </button>
                </div>
            </form>

            {{-- Daftar mata kuliah --}}
            <div class="card">
                <h2 class="card-title">Daftar Mata Kuliah ({{ $courses->count() }})</h2>
                @forelse ($courses as $course)
                    <div class="data-row" wire:key="course-{{ $course->id }}">
                        <div>
                            <strong>{{ $course->name }}</strong>
                            <span class="muted">{{ $course->code }}, {{ $course->credits }} SKS, {{ $course->programStudy?->name ?? 'Umum' }}</span>
                        </div>
                        <div class="row-actions">
                            <button type="button" class="icon-btn sm" wire:click="editCourse({{ $course->id }})" aria-label="Ubah">
                                <x-app-icon name="edit" />
                            </button>
                            <button type="button" class="icon-btn sm danger" wire:click="deleteCourse({{ $course->id }})"
                                    wire:confirm="Hapus mata kuliah ini?" aria-label="Hapus">
                                <x-app-icon name="trash" />
                            </button>
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Belum ada mata kuliah" icon="book" />
                @endforelse
            </div>
        </div>
    @endif
</div>
