<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * KanbanBoard = papan tugas milik mahasiswa dengan 3 kolom
 * (Belum / Dikerjakan / Selesai).
 *
 * Fitur:
 *  - Tambah, ubah, hapus tugas (CRUD).
 *  - Label tingkat kesulitan (Mudah / Sedang / Sulit).
 *  - Pindahkan kartu antar kolom dengan drag & drop (lihat kanban-board.blade.php).
 *  - Cari tugas & filter berdasarkan tingkat kesulitan.
 */
#[Title('Papan Kanban')]
class KanbanBoard extends Component
{
    // Bidang form (dipakai untuk tambah & ubah)
    public string $title = '';

    public ?string $description = null;

    public ?string $courseId = null;

    public string $difficulty = Task::DIFFICULTY_MEDIUM;

    public ?string $dueDate = null;

    public string $status = Task::STATUS_TODO;

    // Kondisi halaman
    public ?int $editingTaskId = null;

    public bool $showModal = false;

    public string $search = '';

    public string $difficultyFilter = '';

    /** Aturan validasi form tugas. */
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'courseId' => ['nullable', 'exists:courses,id'],
            'difficulty' => ['required', Rule::in(Task::DIFFICULTIES)],
            'dueDate' => ['nullable', 'date'],
            'status' => ['required', Rule::in(Task::STATUSES)],
        ];
    }

    /** Buka modal untuk membuat tugas baru pada kolom tertentu. */
    public function openCreate(string $status = Task::STATUS_TODO): void
    {
        $this->resetForm();
        $this->status = $status;
        $this->showModal = true;
    }

    /** Buka modal untuk mengubah tugas yang sudah ada. */
    public function editTask(int $taskId): void
    {
        $task = $this->ownTask($taskId);

        $this->editingTaskId = $task->id;
        $this->title = $task->title;
        $this->description = $task->description;
        $this->courseId = $task->course_id === null ? null : (string) $task->course_id;
        $this->difficulty = $task->difficulty;
        $this->dueDate = $task->due_date?->toDateString();
        $this->status = $task->status;
        $this->showModal = true;
    }

    /** Simpan tugas (baru atau hasil ubah). */
    public function saveTask(): void
    {
        // Ubah input kosong menjadi null supaya konsisten di database.
        $this->courseId = $this->courseId ?: null;
        $this->dueDate = $this->dueDate ?: null;
        $this->description = $this->description ?: null;

        $validated = $this->validate();
        $user = auth()->user();

        $payload = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'course_id' => $validated['courseId'],
            'difficulty' => $validated['difficulty'],
            'due_date' => $validated['dueDate'],
            'status' => $validated['status'],
        ];

        if ($this->editingTaskId !== null) {
            // Ubah tugas yang ada.
            $task = $this->ownTask($this->editingTaskId);
            $payload['completed_at'] = $this->resolveCompletedAt($payload['status'], $task);
            $task->update($payload);
            $message = 'Tugas berhasil diperbarui.';
        } else {
            // Buat tugas baru: taruh di urutan paling bawah kolomnya.
            $payload['user_id'] = $user->id;
            $payload['position'] = (int) $user->tasks()->where('status', $payload['status'])->max('position') + 1;
            $payload['completed_at'] = $payload['status'] === Task::STATUS_DONE ? now() : null;
            $user->tasks()->create($payload);
            $message = 'Tugas baru ditambahkan ke papan.';
        }

        $this->closeModal();
        $this->dispatch('notify', message: $message, type: 'success');
    }

    /** Hapus tugas. */
    public function deleteTask(int $taskId): void
    {
        $this->ownTask($taskId)->delete();

        $this->closeModal();
        $this->dispatch('notify', message: 'Tugas dihapus dari papan.', type: 'success');
    }

    /**
     * Pindahkan kartu ke kolom lain (atau ke urutan tertentu) — dipanggil dari
     * drag & drop. $position adalah indeks tempat kartu dijatuhkan di kolom
     * tujuan (0 = paling atas). Bila null, kartu dijatuhkan di paling bawah.
     */
    public function moveTask(int $taskId, string $status, ?int $position = null): void
    {
        if (! in_array($status, Task::STATUSES, true)) {
            return;
        }

        $user = auth()->user();
        $task = $this->ownTask($taskId);

        DB::transaction(function () use ($user, $task, $status, $position): void {
            // Kartu lain yang sudah ada di kolom tujuan, urut sesuai posisi.
            $ordered = $user->tasks()
                ->where('status', $status)
                ->whereKeyNot($task->id)
                ->orderBy('position')
                ->orderBy('id')
                ->get();

            // Sisipkan kartu yang dipindah pada indeks hasil drag & drop.
            $index = $position === null ? $ordered->count() : max(0, min($position, $ordered->count()));
            $ordered->splice($index, 0, [$task]);

            // Tulis ulang status & urutan (0,1,2,…) untuk seluruh kolom.
            foreach ($ordered as $order => $item) {
                $item->status = $status;
                $item->position = $order;
                $item->completed_at = $status === Task::STATUS_DONE ? ($item->completed_at ?? now()) : null;
                $item->save();
            }
        });

        $this->dispatch('notify', message: 'Tugas dipindahkan ke "'.$this->columnName($status).'".', type: 'success');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingTaskId = null;
        $this->resetForm();
        $this->resetErrorBag();
    }

    public function render()
    {
        $user = auth()->user();

        $tasks = $user->tasks()
            ->with('course')
            ->when($this->search !== '', fn ($query) => $query->where('title', 'like', '%'.$this->search.'%'))
            ->when($this->difficultyFilter !== '', fn ($query) => $query->where('difficulty', $this->difficultyFilter))
            ->orderBy('position')
            ->orderBy('due_date')
            ->get();

        return view('livewire.student.kanban-board', [
            'columns' => [
                Task::STATUS_TODO => $tasks->where('status', Task::STATUS_TODO)->values(),
                Task::STATUS_IN_PROGRESS => $tasks->where('status', Task::STATUS_IN_PROGRESS)->values(),
                Task::STATUS_DONE => $tasks->where('status', Task::STATUS_DONE)->values(),
            ],
            'courses' => Course::orderBy('name')->get(),
        ]);
    }

    // ---------------------------------------------------------------------
    // Method bantu (private)
    // ---------------------------------------------------------------------

    /** Ambil tugas milik user yang login (mencegah membuka tugas orang lain). */
    private function ownTask(int $taskId): Task
    {
        return auth()->user()->tasks()->findOrFail($taskId);
    }

    /** Tentukan nilai completed_at saat status berubah. */
    private function resolveCompletedAt(string $status, Task $existing): mixed
    {
        return match ($status) {
            Task::STATUS_DONE => $existing->completed_at ?? now(),
            default => null,
        };
    }

    private function resetForm(): void
    {
        $this->title = '';
        $this->description = null;
        $this->courseId = null;
        $this->difficulty = Task::DIFFICULTY_MEDIUM;
        $this->dueDate = null;
        $this->status = Task::STATUS_TODO;
    }

    private function columnName(string $status): string
    {
        return match ($status) {
            Task::STATUS_IN_PROGRESS => 'Dikerjakan',
            Task::STATUS_DONE => 'Selesai',
            default => 'Belum',
        };
    }
}
